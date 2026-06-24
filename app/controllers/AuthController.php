<?php

require_once APP_PATH . '/controllers/BaseController.php';
require_once APP_PATH . '/models/UserModel.php';

class AuthController extends BaseController
{
    private UserModel $userModel;

    /** Max failed attempts before lockout */
    private const MAX_ATTEMPTS   = 5;

    /** Lockout duration in seconds (15 minutes) */
    private const LOCKOUT_SECONDS = 900;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // ── Login ────────────────────────────────────────────────
    public function login(): void
    {
        if (Auth::check()) {
            redirect('?page=dashboard');
        }

        // Generate fresh CAPTCHA for the form
        $captcha = Captcha::generate();

        $data = [
            'title'          => 'Login',
            'errors'         => [],
            'email'          => '',
            'captcha_svg'    => Captcha::svg($captcha['question']),
            'captcha_token'  => $captcha['token'],
            'csrf_field'     => CSRF::field(),
            'is_locked'      => false,
            'lockout_remaining' => 0,
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::check();

            // ── Check brute-force lockout ─────────────────────
            $lockoutInfo = $this->getLockoutInfo();
            if ($lockoutInfo['locked']) {
                $data['is_locked']          = true;
                $data['lockout_remaining']  = $lockoutInfo['remaining'];
                // Regenerate CAPTCHA so old token isn't reused
                $data = $this->refreshCaptcha($data);
                $this->renderLogin($data);
                return;
            }

            $email    = sanitize($_POST['email']          ?? '');
            $password = $_POST['password']                ?? '';
            $captchaAnswer = trim($_POST['captcha_answer'] ?? '');
            $captchaToken  = sanitize($_POST['captcha_token']  ?? '');
            $errors   = [];

            // ── Validate CAPTCHA first ────────────────────────
            if (empty($captchaAnswer)) {
                $errors[] = 'Please enter the CAPTCHA answer.';
            } elseif (!Captcha::verify($captchaAnswer, $captchaToken)) {
                $errors[] = 'Incorrect CAPTCHA answer. Please try again.';
            }

            // ── Validate fields ───────────────────────────────
            if (empty($errors)) {
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $errors[] = 'Please enter a valid email address.';
                }
                if (strlen($password) < 6) {
                    $errors[] = 'Password must be at least 6 characters.';
                }
            }

            // ── Authenticate ──────────────────────────────────
            if (empty($errors)) {
                $user = $this->userModel->findByEmail($email);

                if ($user && password_verify($password, $user['password'])) {
                    // Success — clear attempt counter
                    $this->clearAttempts();
                    Auth::login($user);
                    $this->userModel->updateLastLogin((int)$user['id']);
                    logActivity('LOGIN', 'auth', 'User logged in', (int)$user['id']);
                    redirect('?page=dashboard');
                } else {
                    // Failed — record attempt
                    $attempts = $this->recordAttempt();
                    $remaining = self::MAX_ATTEMPTS - $attempts;

                    if ($attempts >= self::MAX_ATTEMPTS) {
                        logActivity('LOGIN_LOCKED', 'auth', "Account locked after {$attempts} failed attempts for: {$email}");
                        $lockoutInfo = $this->getLockoutInfo();
                        $data['is_locked']         = true;
                        $data['lockout_remaining'] = $lockoutInfo['remaining'];
                    } else {
                        $errors[] = "Invalid email or password. {$remaining} attempt(s) remaining.";
                    }
                }
            }

            $data['errors'] = $errors;
            $data['email']  = $email;
            // Regenerate CAPTCHA on every failed attempt
            $data = $this->refreshCaptcha($data);
        }

        $this->renderLogin($data);
    }

    // ── Logout ───────────────────────────────────────────────
    public function logout(): void
    {
        logActivity('LOGOUT', 'auth', 'User logged out');
        Auth::logout();
        redirect('?page=auth&action=login');
    }

    // ── Forgot Password ──────────────────────────────────────
    public function forgot(): void
    {
        $data = ['title' => 'Forgot Password'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::check();
            $email = sanitize($_POST['email'] ?? '');

            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $token = bin2hex(random_bytes(32));
                if ($this->userModel->setResetToken($email, $token)) {
                    $resetLink = APP_URL . '?page=auth&action=reset&token=' . $token;
                    $data['message']    = 'If that email exists, a reset link has been sent.';
                    $data['debug_link'] = $resetLink; // remove in production
                } else {
                    $data['message'] = 'If that email exists, a reset link has been sent.';
                }
            }
        }

        $data['csrf_field'] = CSRF::field();
        extract($data);
        require APP_PATH . '/views/auth/forgot.php';
    }

    // ── Reset Password ────────────────────────────────────────
    public function reset(): void
    {
        $token = sanitize($_GET['token'] ?? '');
        $user  = $this->userModel->findByResetToken($token);

        if (!$user) {
            Session::flash('error', 'Invalid or expired reset link.');
            redirect('?page=auth&action=login');
        }

        $data = ['title' => 'Reset Password', 'token' => $token];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            CSRF::check();
            $password = $_POST['password']         ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';

            if (strlen($password) < 8) {
                $data['error'] = 'Password must be at least 8 characters.';
            } elseif ($password !== $confirm) {
                $data['error'] = 'Passwords do not match.';
            } else {
                $this->userModel->resetPassword((int)$user['id'], $password);
                Session::flash('success', 'Password reset successfully. Please log in.');
                redirect('?page=auth&action=login');
            }
        }

        $data['csrf_field'] = CSRF::field();
        extract($data);
        require APP_PATH . '/views/auth/reset.php';
    }

    // ── Private: render login view ────────────────────────────
    private function renderLogin(array $data): void
    {
        extract($data);
        require APP_PATH . '/views/auth/login.php';
    }

    // ── Private: regenerate CAPTCHA fields ───────────────────
    private function refreshCaptcha(array $data): array
    {
        $captcha               = Captcha::generate();
        $data['captcha_svg']   = Captcha::svg($captcha['question']);
        $data['captcha_token'] = $captcha['token'];
        return $data;
    }

    // ── Private: brute-force helpers ─────────────────────────

    /** Session key for attempt tracking (IP-based) */
    private function attemptKey(): string
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        return '_login_attempts_' . md5($ip);
    }

    /** Record a failed attempt; return total count */
    private function recordAttempt(): int
    {
        $key  = $this->attemptKey();
        $data = $_SESSION[$key] ?? ['count' => 0, 'first' => time()];

        // Reset window if last window expired
        if (time() - $data['first'] > self::LOCKOUT_SECONDS) {
            $data = ['count' => 0, 'first' => time()];
        }

        $data['count']++;
        $data['last'] = time();

        if ($data['count'] >= self::MAX_ATTEMPTS) {
            $data['locked_at'] = time();
        }

        $_SESSION[$key] = $data;
        return $data['count'];
    }

    /** Get current lockout status */
    private function getLockoutInfo(): array
    {
        $key  = $this->attemptKey();
        $data = $_SESSION[$key] ?? null;

        if (!$data || $data['count'] < self::MAX_ATTEMPTS) {
            return ['locked' => false, 'remaining' => 0];
        }

        $lockedAt  = $data['locked_at'] ?? $data['last'] ?? time();
        $elapsed   = time() - $lockedAt;
        $remaining = self::LOCKOUT_SECONDS - $elapsed;

        if ($remaining <= 0) {
            // Lockout expired — clear
            unset($_SESSION[$key]);
            return ['locked' => false, 'remaining' => 0];
        }

        return ['locked' => true, 'remaining' => $remaining];
    }

    /** Clear failed attempt counter on successful login */
    private function clearAttempts(): void
    {
        unset($_SESSION[$this->attemptKey()]);
    }
}
