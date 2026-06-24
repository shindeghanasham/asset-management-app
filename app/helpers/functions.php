<?php
/**
 * Global Helper Functions
 */

/** Sanitize user input (strip tags, trim) */
function sanitize(mixed $input): string
{
    return htmlspecialchars(strip_tags(trim((string)$input)), ENT_QUOTES, 'UTF-8');
}

/** Redirect to a URL */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit();
}

/** Return JSON response */
function jsonResponse(array $data, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit();
}

/** Format a date string */
function formatDate(?string $date, string $format = 'd M Y'): string
{
    if (!$date) return '—';
    $dt = DateTime::createFromFormat('Y-m-d', substr($date, 0, 10));
    return $dt ? $dt->format($format) : '—';
}

/** Format datetime */
function formatDateTime(?string $dt): string
{
    if (!$dt) return '—';
    $d = new DateTime($dt);
    return $d->format('d M Y, h:i A');
}

/** Get status badge HTML */
function statusBadge(string $status): string
{
    $map = [
        'available'        => 'success',
        'assigned'         => 'primary',
        'damaged'          => 'danger',
        'lost'             => 'dark',
        'maintenance'      => 'warning',
        'pending'          => 'warning',
        'confirmed'        => 'success',
        'return_requested' => 'info',
        'returned'         => 'secondary',
        'open'             => 'danger',
        'reviewed'         => 'warning',
        'resolved'         => 'success',
    ];
    $class = $map[$status] ?? 'secondary';
    $label = ucwords(str_replace('_', ' ', $status));
    return "<span class=\"badge bg-{$class}\">{$label}</span>";
}

/** Log an activity */
function logActivity(string $action, string $module, string $description, ?int $userId = null): void
{
    try {
        $db     = Database::getInstance();
        $uid    = $userId ?? Auth::id();
        $ip     = $_SERVER['REMOTE_ADDR'] ?? null;
        $ua     = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
        $db->execute(
            "INSERT INTO activity_logs (user_id, action, module, description, ip_address, user_agent)
             VALUES (?, ?, ?, ?, ?, ?)",
            [$uid, $action, $module, $description, $ip, $ua]
        );
    } catch (Exception $e) {
        error_log('logActivity failed: ' . $e->getMessage());
    }
}

/** Send a notification to a user */
function notify(int $userId, string $title, string $message, string $type = 'info', ?string $link = null): void
{
    try {
        $db = Database::getInstance();
        $db->execute(
            "INSERT INTO notifications (user_id, title, message, type, link) VALUES (?, ?, ?, ?, ?)",
            [$userId, $title, $message, $type, $link]
        );
    } catch (Exception $e) {
        error_log('notify failed: ' . $e->getMessage());
    }
}

/** Base URL helper */
function baseUrl(string $path = ''): string
{
    return APP_URL . ($path ? '/' . ltrim($path, '/') : '');
}

/** Asset URL helper */
function asset(string $path): string
{
    return APP_URL . '/assets/' . ltrim($path, '/');
}

/** Check if warranty is expiring within 90 days */
function warrantyStatus(?string $expiry): string
{
    if (!$expiry) return 'unknown';
    $exp  = new DateTime($expiry);
    $now  = new DateTime();
    $diff = $now->diff($exp);
    if ($exp < $now) return 'expired';
    if ($diff->days <= 90) return 'expiring';
    return 'valid';
}

/** Truncate a string */
function truncate(string $str, int $len = 50): string
{
    return strlen($str) > $len ? substr($str, 0, $len) . '…' : $str;
}