<?php

/**
 * Captcha Helper
 * ─────────────────────────────────────────────────────────────
 * Self-hosted math CAPTCHA — no external API or library needed.
 * Generates a random arithmetic question, stores the answer in
 * the PHP session, and validates the submitted answer.
 *
 * Usage in controller:
 *   $captcha = Captcha::generate();   // returns ['question' => '...', 'token' => '...']
 *   Captcha::verify($_POST['captcha_answer'], $_POST['captcha_token']);
 */

class Captcha
{
    private const SESSION_KEY = '_captcha_store';
    private const EXPIRY      = 300; // 5 minutes

    // ── Generate a new CAPTCHA question ──────────────────────
    public static function generate(): array
    {
        // Pick two random integers and an operator
        $operators = ['+', '-', '×'];
        $op        = $operators[array_rand($operators)];

        switch ($op) {
            case '+':
                $a = random_int(3, 20);
                $b = random_int(2, 15);
                $answer = $a + $b;
                break;
            case '-':
                $a = random_int(10, 25);
                $b = random_int(2, $a - 1);   // always positive result
                $answer = $a - $b;
                break;
            case '×':
                $a = random_int(2, 9);
                $b = random_int(2, 9);
                $answer = $a * $b;
                break;
            default:
                $a = $b = $answer = 0;
        }

        $question = "{$a} {$op} {$b} = ?";
        $token    = bin2hex(random_bytes(16));

        // Store answer in session keyed by token
        if (!isset($_SESSION[self::SESSION_KEY])) {
            $_SESSION[self::SESSION_KEY] = [];
        }

        // Purge expired entries
        self::purge();

        $_SESSION[self::SESSION_KEY][$token] = [
            'answer'  => (string)$answer,
            'expires' => time() + self::EXPIRY,
        ];

        return [
            'question' => $question,
            'token'    => $token,
        ];
    }

    // ── Verify submitted answer ───────────────────────────────
    public static function verify(string $submitted, string $token): bool
    {
        self::purge();

        $store = $_SESSION[self::SESSION_KEY] ?? [];

        if (!isset($store[$token])) {
            return false; // token not found or expired
        }

        $correct = $store[$token]['answer'];

        // Always consume the token (one-time use)
        unset($_SESSION[self::SESSION_KEY][$token]);

        return trim($submitted) === $correct;
    }

    // ── Purge expired tokens ──────────────────────────────────
    private static function purge(): void
    {
        if (!isset($_SESSION[self::SESSION_KEY])) return;
        $now = time();
        foreach ($_SESSION[self::SESSION_KEY] as $tok => $entry) {
            if ($entry['expires'] < $now) {
                unset($_SESSION[self::SESSION_KEY][$tok]);
            }
        }
    }

    // ── Render the CAPTCHA image as inline SVG ────────────────
    public static function svg(string $question): string
    {
        // Slightly distort characters for basic bot resistance
        $chars  = str_split($question);
        $width  = max(160, count($chars) * 16 + 24);
        $height = 48;
        $svg    = '';

        // Background with subtle noise lines
        $svg .= "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"{$width}\" height=\"{$height}\" "
            . "style=\"background:#f0f3ff;border-radius:8px;border:1.5px solid #d0d8f0\">";

        // Noise lines
        for ($i = 0; $i < 4; $i++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);
            $c  = sprintf('#%06x', random_int(0xaabbcc, 0xccddee));
            $svg .= "<line x1=\"{$x1}\" y1=\"{$y1}\" x2=\"{$x2}\" y2=\"{$y2}\" "
                . "stroke=\"{$c}\" stroke-width=\"1\" opacity=\"0.5\"/>";
        }

        // Noise dots
        for ($i = 0; $i < 12; $i++) {
            $cx = random_int(0, $width);
            $cy = random_int(0, $height);
            $r  = random_int(1, 2);
            $c  = sprintf('#%06x', random_int(0x8899aa, 0xbbccdd));
            $svg .= "<circle cx=\"{$cx}\" cy=\"{$cy}\" r=\"{$r}\" fill=\"{$c}\" opacity=\"0.6\"/>";
        }

        // Text characters with slight random rotation & vertical jitter
        $x = 14;
        foreach ($chars as $char) {
            $rot  = random_int(-12, 12);
            $cy   = $height / 2 + random_int(-3, 3);
            $fill = sprintf('#%06x', random_int(0x1a2035, 0x3a4a6a));
            $size = random_int(17, 21);
            $svg .= "<text x=\"{$x}\" y=\"{$cy}\" "
                . "font-family=\"monospace\" font-size=\"{$size}\" font-weight=\"700\" "
                . "fill=\"{$fill}\" dominant-baseline=\"middle\" "
                . "transform=\"rotate({$rot},{$x},{$cy})\">"
                . htmlspecialchars($char) . "</text>";
            $x += random_int(13, 17);
        }

        $svg .= '</svg>';
        return $svg;
    }
}
