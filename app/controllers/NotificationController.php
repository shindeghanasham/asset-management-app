<?php
// ── Notification Controller ──────────────────────────────────

require_once APP_PATH . '/controllers/BaseController.php';

class NotificationController extends BaseController
{
    public function __construct() { Auth::requireLogin(); }

    public function index(): void
    {
        $db  = Database::getInstance();
        $uid = Auth::id();
        $notifications = $db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50",
            [$uid]
        );
        // Mark all as read
        $db->execute("UPDATE notifications SET is_read = 1 WHERE user_id = ?", [$uid]);

        $this->view('partials.notifications', compact('notifications') + ['title' => 'Notifications']);
    }

    public function count(): void
    {
        $db  = Database::getInstance();
        $c   = $db->fetchColumn("SELECT COUNT(*) FROM notifications WHERE user_id = ? AND is_read = 0", [Auth::id()]);
        jsonResponse(['count' => (int)$c]);
    }
}