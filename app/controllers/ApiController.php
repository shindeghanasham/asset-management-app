<?php

/**
 * API Controller
 * Lightweight JSON endpoints for AJAX-only calls.
 */

require_once APP_PATH . '/controllers/BaseController.php';

class ApiController extends BaseController
{
    public function __construct()
    {
        // API endpoints are public (no auth required for captcha)
    }

    /**
     * POST ?page=api&action=captcha
     * Returns a fresh CAPTCHA SVG + token as JSON.
     */
    public function captcha(): void
    {
        // Basic CSRF check via header or POST body
        $token = $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? $_POST['csrf_token']
            ?? (json_decode(file_get_contents('php://input'), true)['csrf_token'] ?? '');

        $stored = Session::get(CSRF_TOKEN_NAME, '');
        if (empty($token) || !hash_equals($stored, $token)) {
            jsonResponse(['success' => false, 'message' => 'Invalid CSRF token.'], 403);
        }

        $captcha = Captcha::generate();

        jsonResponse([
            'success' => true,
            'svg'     => Captcha::svg($captcha['question']),
            'token'   => $captcha['token'],
        ]);
    }
}
