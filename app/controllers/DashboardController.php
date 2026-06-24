<?php

require_once APP_PATH . '/controllers/BaseController.php';
require_once APP_PATH . '/models/DeviceModel.php';
require_once APP_PATH . '/models/AssignmentModel.php';
require_once APP_PATH . '/models/ReportModel.php';

class DashboardController extends BaseController
{
    public function index(): void
    {
        Auth::requireLogin();

        if (Auth::isAdmin()) {
            $this->adminDashboard();
        } else {
            $this->supervisorDashboard();
        }
    }

    private function adminDashboard(): void
    {
        $deviceModel     = new DeviceModel();
        $assignmentModel = new AssignmentModel();
        $reportModel     = new ReportModel();
        $db              = Database::getInstance();

        $deviceStats     = $deviceModel->countByStatus();
        $assignmentStats = $assignmentModel->countByStatus();
        $reportStats     = $reportModel->countByType();
        $recentActivity  = $assignmentModel->getRecentActivity(10);
        $devicesByType   = $deviceModel->countByType();
        $expiringWarranty = $deviceModel->getExpiringWarranty(90);

        $recentLogs = $db->fetchAll(
            "SELECT al.*, u.name AS user_name
             FROM activity_logs al
             LEFT JOIN users u ON u.id = al.user_id
             ORDER BY al.created_at DESC LIMIT 8"
        );

        $this->view('admin.dashboard', compact(
            'deviceStats', 'assignmentStats', 'reportStats',
            'recentActivity', 'devicesByType', 'expiringWarranty', 'recentLogs'
        ) + ['title' => 'Admin Dashboard']);
    }

    private function supervisorDashboard(): void
    {
        $assignmentModel = new AssignmentModel();
        $uid = Auth::id();

        $activeAssignments  = $assignmentModel->getActiveBySupervisor($uid);
        $assignmentHistory  = $assignmentModel->getHistoryBySupervisor($uid);
        $totalAssigned      = count($activeAssignments);

        // Unread notifications
        $db = Database::getInstance();
        $notifications = $db->fetchAll(
            "SELECT * FROM notifications WHERE user_id = ? AND is_read = 0 ORDER BY created_at DESC LIMIT 5",
            [$uid]
        );

        $this->view('supervisor.dashboard', compact(
            'activeAssignments', 'assignmentHistory', 'totalAssigned', 'notifications'
        ) + ['title' => 'My Dashboard']);
    }
}