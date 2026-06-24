<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — <?= APP_NAME ?></title>
    <link rel="icon" href="<?= APP_URL ?>/images/images.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/css/app.css" rel="stylesheet">
    <style>
        /* ── Login Page Extras ─────────────────────────────── */
        .login-page {
            background: linear-gradient(135deg, #1a2035 0%, #252d47 60%, #1a2035 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
            overflow: hidden;
        }

        /* Animated background orbs */
        .login-page::before,
        .login-page::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .15;
            animation: orbFloat 8s ease-in-out infinite alternate;
        }

        .login-page::before {
            width: 500px;
            height: 500px;
            background: #4f75ff;
            top: -150px;
            left: -150px;
        }

        .login-page::after {
            width: 400px;
            height: 400px;
            background: #00d4aa;
            bottom: -100px;
            right: -100px;
            animation-delay: -4s;
        }

        @keyframes orbFloat {
            from {
                transform: translate(0, 0) scale(1);
            }

            to {
                transform: translate(30px, 20px) scale(1.08);
            }
        }

        /* Card */
        .login-card {
            background: #fff;
            border-radius: 20px;
            padding: clamp(1.25rem, 4vw, 2.5rem);
              width: min(100%, 440px);
    max-width: 440px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, .35);
            position: relative;
            z-index: 1;
            animation: loginCardIn .45s cubic-bezier(.22, .61, .36, 1) both;
        }

        @keyframes loginCardIn {
            from {
                opacity: 0;
                transform: translateY(24px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Logo */
        .login-logo {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .login-logo .logo-icon {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #4f75ff, #00d4aa);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            color: #fff;
            margin: 0 auto 1rem;
            box-shadow: 0 8px 24px rgba(79, 117, 255, .35);
            animation: logoPop .5s cubic-bezier(.34, 1.56, .64, 1) .2s both;
        }

        @keyframes logoPop {
            from {
                transform: scale(.5) rotate(-10deg);
                opacity: 0;
            }

            to {
                transform: scale(1) rotate(0deg);
                opacity: 1;
            }
        }

        .login-logo h1 {
            font-size: 1.15rem;
            font-weight: 800;
            margin: 0 0 .2rem;
            color: #1a2035;
        }

        .login-logo small {
            color: #8892a4;
            font-size: .8rem;
        }

        /* Input group icon fix */
        .input-group-text {
            background: #f4f6fc;
            border-color: #e0e5f0;
            color: #8892a4;
        }

        .form-control {
            border-color: #e0e5f0;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus {
            border-color: #4f75ff;
            box-shadow: 0 0 0 3px rgba(79, 117, 255, .12);
        }

        /* CAPTCHA box */
        .captcha-box {
            background: #f8faff;
            border: 1.5px solid #e0e5f0;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1.25rem;
        }

        .captcha-display {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: .85rem;
        }

        .captcha-display svg {
            flex-shrink: 0;
            border-radius: 8px;
        }

        .captcha-refresh {
            cursor: pointer;
            color: #4f75ff;
            font-size: 1.1rem;
            transition: transform .3s ease;
            background: none;
            border: none;
            padding: .25rem;
            border-radius: 6px;
            line-height: 1;
        }

        .captcha-refresh:hover {
            background: #eaedff;
            transform: rotate(180deg);
        }

        .captcha-input-wrap label {
            font-size: .75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .7px;
            color: #8892a4;
            display: block;
            margin-bottom: .35rem;
        }

        .captcha-input-wrap input {
            text-align: center;
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: 2px;
            width: 110px;
            border-radius: 8px;
            border: 1.5px solid #e0e5f0;
            padding: .45rem .5rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .captcha-input-wrap input:focus {
            outline: none;
            border-color: #4f75ff;
            box-shadow: 0 0 0 3px rgba(79, 117, 255, .12);
        }

        .captcha-input-wrap input.is-invalid {
            border-color: #e74c3c;
            box-shadow: 0 0 0 3px rgba(231, 76, 60, .1);
        }

        .captcha-input-wrap input.is-valid {
            border-color: #00b894;
            box-shadow: 0 0 0 3px rgba(0, 184, 148, .1);
        }

        .captcha-hint {
            font-size: .7rem;
            color: #b0bac9;
            margin-top: .4rem;
            display: flex;
            align-items: center;
            gap: .3rem;
        }

        /* Lockout banner */
        .lockout-banner {
            background: linear-gradient(135deg, #fee8e8, #fff0f0);
            border: 1.5px solid #f5c6cb;
            border-radius: 12px;
            padding: 1.1rem 1.25rem;
            text-align: center;
        }

        .lockout-banner .lock-icon {
            font-size: 2.2rem;
            color: #e74c3c;
            display: block;
            margin-bottom: .5rem;
            animation: lockShake .5s ease;
        }

        @keyframes lockShake {

            0%,
            100% {
                transform: translateX(0);
            }

            20% {
                transform: translateX(-5px);
            }

            40% {
                transform: translateX(5px);
            }

            60% {
                transform: translateX(-3px);
            }

            80% {
                transform: translateX(3px);
            }
        }

        .lockout-timer {
            font-size: 1.6rem;
            font-weight: 800;
            color: #e74c3c;
            letter-spacing: 1px;
            font-variant-numeric: tabular-nums;
        }

        .lockout-label {
            font-size: .78rem;
            color: #888;
            margin-top: .3rem;
        }

        /* Attempt indicator dots */
        .attempt-dots {
            display: flex;
            gap: .4rem;
            justify-content: center;
            margin-bottom: 1rem;
        }

        .attempt-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            border: 1.5px solid #e0e5f0;
            transition: all .3s ease;
        }

        .attempt-dot.used {
            background: #e74c3c;
            border-color: #e74c3c;
        }

        .attempt-dot.active {
            background: #f39c12;
            border-color: #f39c12;
            animation: dotPulse .8s ease infinite;
        }

        @keyframes dotPulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.3);
            }
        }

        /* Sign in button */
        .btn-signin {
            background: linear-gradient(135deg, #4f75ff, #3a5ce5);
            border: none;
            padding: .7rem 1rem;
            font-weight: 600;
            font-size: .95rem;
            border-radius: 10px;
            transition: transform .15s, box-shadow .15s, opacity .15s;
            box-shadow: 0 4px 16px rgba(79, 117, 255, .35);
        }

        .btn-signin:hover:not(:disabled) {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(79, 117, 255, .45);
        }

        .btn-signin:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-signin:disabled {
            opacity: .6;
            cursor: not-allowed;
        }

        /* Demo badge */
        .demo-badge {
            background: #f4f6fc;
            border: 1px dashed #d0d8f0;
            border-radius: 10px;
            padding: .6rem 1rem;
            font-size: .75rem;
            color: #8892a4;
            text-align: center;
            margin-top: .75rem;
        }

        .demo-badge strong {
            color: #4f75ff;
        }

        /* Password strength indicator (future use) */
        .form-label.fw-600 {
            font-size: .85rem;
            color: #4a5568;
        }

        @media (max-width: 576px) {

    .login-page {
        padding: .75rem;
    }

    .login-card {
        border-radius: 16px;
        padding: 1.25rem;
    }

    .input-group-text {
        min-width: 44px;
        justify-content: center;
    }

    .demo-badge {
        font-size: .7rem;
        padding: .75rem;
    }

    .captcha-box {
        padding: .85rem;
    }

    .btn-signin {
        font-size: .9rem;
    }

    .lockout-banner {
        padding: .9rem;
    }
}
    </style>
</head>

<body class="login-page">

    <div class="login-card">

        <!-- Logo -->
        <div class="login-logo">
            <!-- <div class="logo-icon">
                <i class="bi bi-boxes"></i>
            </div> -->
            <img src="<?= APP_URL ?>/images/images.png" alt="Logo" width="80" height="80" class="me-2">
            <h1><?= APP_NAME ?></h1>
            <small>Sign in to your account to continue</small>
        </div>

        <!-- Flash success (e.g. after password reset) -->
        <?php $flash = Session::flash('success');
        if ($flash): ?>
            <div class="alert alert-success py-2 mb-3 small">
                <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flash) ?>
            </div>
        <?php endif; ?>

        <!-- Error alerts -->
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger py-2 mb-3">
                <?php foreach ($errors as $e): ?>
                    <div class="small"><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($e) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- ── LOCKOUT STATE ──────────────────────────────────── -->
        <?php if (!empty($is_locked)): ?>

            <div class="lockout-banner mb-3">
                <i class="bi bi-shield-lock-fill lock-icon"></i>
                <div class="fw-700 mb-1" style="color:#e74c3c">Account Temporarily Locked</div>
                <div class="lockout-timer" id="lockoutTimer">
                    <?= gmdate('i:s', $lockout_remaining) ?>
                </div>
                <div class="lockout-label">
                    Too many failed attempts. Please wait before trying again.
                </div>
            </div>

            <script>
                (function() {
                    let remaining = <?= (int)$lockout_remaining ?>;
                    const el = document.getElementById('lockoutTimer');
                    const tick = setInterval(() => {
                        remaining--;
                        if (remaining <= 0) {
                            clearInterval(tick);
                            el.textContent = '00:00';
                            setTimeout(() => location.reload(), 500);
                            return;
                        }
                        const m = String(Math.floor(remaining / 60)).padStart(2, '0');
                        const s = String(remaining % 60).padStart(2, '0');
                        el.textContent = `${m}:${s}`;
                    }, 1000);
                })();
            </script>

        <?php else: ?>

            <!-- ── LOGIN FORM ──────────────────────────────────────── -->
            <form method="POST" action="?page=auth&action=login" id="loginForm" novalidate>
                <?= $csrf_field ?>
                <input type="hidden" name="captcha_token" id="captchaToken" value="<?= htmlspecialchars($captcha_token) ?>">

                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label fw-600">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="email" id="emailInput" class="form-control"
                            value="<?= htmlspecialchars($email ?? '') ?>"
                            placeholder="you@stocktally.com" required autofocus >
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label fw-600">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" class="form-control"
                            id="passwordInput" placeholder="••••••••" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePwd" title="Show/hide password">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember + Forgot -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Remember me</label>
                    </div>
                    <a href="?page=auth&action=forgot" class="small text-primary text-decoration-none fw-600">
                        Forgot password?
                    </a>
                </div>

                <!-- ── CAPTCHA ─────────────────────────────────────────── -->
                <div class="captcha-box">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-600" style="color:#4a5568">
                            <i class="bi bi-shield-check me-1 text-primary"></i>Security Verification
                        </span>
                        <button type="button" class="captcha-refresh" id="refreshCaptcha" title="Refresh CAPTCHA">
                            <i class="bi bi-arrow-clockwise"></i>
                        </button>
                    </div>

                    <div class="captcha-display">
                        <!-- SVG CAPTCHA image (server-generated) -->
                        <div id="captchaImage"><?= $captcha_svg ?></div>

                        <div class="captcha-input-wrap">
                            <label for="captchaAnswer">Your Answer</label>
                            <input type="text" name="captcha_answer" id="captchaAnswer"
                                maxlength="4" inputmode="numeric" pattern="[0-9\-]*"
                                placeholder="= ?" autocomplete="off" required>
                            <div class="captcha-hint">
                                <i class="bi bi-info-circle" style="font-size:.65rem"></i>
                                Solve the math problem above
                            </div>
                        </div>
                    </div>

                    <!-- Loading state for CAPTCHA refresh -->
                    <div id="captchaLoading" style="display:none;text-align:center;padding:.5rem 0">
                        <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                        <span class="small text-muted ms-2">Refreshing…</span>
                    </div>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn btn-signin btn-primary w-100 mb-2" id="btnSignIn">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    <span class="btn-text">Sign In</span>
                </button>

            </form>

        <?php endif; ?>

    </div>

    <script>
        /* ── Password toggle ────────────────────────────────── */
        document.getElementById('togglePwd')?.addEventListener('click', function() {
            const inp = document.getElementById('passwordInput');
            const ico = document.getElementById('eyeIcon');
            if (inp.type === 'password') {
                inp.type = 'text';
                ico.className = 'bi bi-eye-slash';
            } else {
                inp.type = 'password';
                ico.className = 'bi bi-eye';
            }
        });

        /* ── CAPTCHA live validation ────────────────────────── */
        const captchaInput = document.getElementById('captchaAnswer');
        captchaInput?.addEventListener('input', function() {
            const val = this.value.trim();
            this.classList.remove('is-invalid', 'is-valid');
            if (val.length > 0 && /^-?\d+$/.test(val)) {
                this.classList.add('is-valid');
            } else if (val.length > 0) {
                this.classList.add('is-invalid');
            }
        });

        /* ── CAPTCHA refresh via AJAX ───────────────────────── */
        document.getElementById('refreshCaptcha')?.addEventListener('click', function() {
            const img = document.getElementById('captchaImage');
            const token = document.getElementById('captchaToken');
            const loading = document.getElementById('captchaLoading');
            const input = document.getElementById('captchaAnswer');
            const btn = this;

            btn.disabled = true;
            loading.style.display = 'block';
            img.style.opacity = '.3';
            input.value = '';
            input.classList.remove('is-valid', 'is-invalid');

            fetch('?page=api&action=captcha', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?= CSRF::token() ?>'
                    },
                    body: JSON.stringify({
                        csrf_token: '<?= CSRF::token() ?>'
                    }),
                })
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        img.innerHTML = data.svg;
                        token.value = data.token;
                    }
                })
                .catch(() => {
                    // Fallback: reload page to get fresh CAPTCHA
                    location.reload();
                })
                .finally(() => {
                    btn.disabled = false;
                    loading.style.display = 'none';
                    img.style.opacity = '1';
                    input.focus();
                });
        });

        /* ── Form submit: add loading state ─────────────────── */
        document.getElementById('loginForm')?.addEventListener('submit', function(e) {
            const btn = document.getElementById('btnSignIn');
            const ans = document.getElementById('captchaAnswer');

            // Basic client-side check before submit
            if (!ans.value.trim()) {
                e.preventDefault();
                ans.classList.add('is-invalid');
                ans.focus();
                return;
            }

            // Button loading state
            btn.disabled = true;
            btn.innerHTML = `
    <span class="spinner-border spinner-border-sm me-2" role="status"></span>
    Signing in…
  `;
        });

        /* ── Auto-focus captcha after email+password filled ─── */
        const emailInp = document.getElementById('emailInput');
        const pwdInp = document.getElementById('passwordInput');

        pwdInp?.addEventListener('blur', function() {
            if (emailInp.value && pwdInp.value) {
                setTimeout(() => captchaInput?.focus(), 100);
            }
        });

        /* ── Enter key on captcha submits form ──────────────── */
        captchaInput?.addEventListener('keydown', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('loginForm')?.requestSubmit();
            }
        });
    </script>

</body>

</html>