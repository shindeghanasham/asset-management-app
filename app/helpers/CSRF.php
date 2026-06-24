<?php
/**
 * CSRF Protection Helper
 */

class CSRF
{
    /** Generate or return existing CSRF token */
    public static function token(): string
    {
        if (!Session::has(CSRF_TOKEN_NAME)) {
            Session::set(CSRF_TOKEN_NAME, bin2hex(random_bytes(32)));
        }
        return Session::get(CSRF_TOKEN_NAME);
    }

    /** Render a hidden CSRF input field */
    public static function field(): string
    {
        return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . self::token() . '">';
    }

    /** Verify the submitted CSRF token */
    public static function verify(): bool
    {
        $submitted = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $stored    = Session::get(CSRF_TOKEN_NAME, '');

        if (!$submitted || !$stored) {
            return false;
        }

        return hash_equals($stored, $submitted);
    }

    /** Verify or die with 403 */
    public static function check(): void
    {
        if (!self::verify()) {
            http_response_code(403);
            die(json_encode(['success' => false, 'message' => 'Invalid CSRF token.']));
        }
    }
}