<?php

require_once APP_PATH . '/controllers/BaseController.php';
require_once APP_PATH . '/models/ReportModel.php';
require_once APP_PATH . '/models/DeviceModel.php';

class ReportController extends BaseController
{
    private ReportModel  $model;
    private DeviceModel  $deviceModel;

    public function __construct()
    {
        Auth::requireLogin();
        $this->model       = new ReportModel();
        $this->deviceModel = new DeviceModel();
    }

    // ── Admin: damage & lost reports ────────────────────────
    public function index(): void
    {
        Auth::requireAdmin();
        $type    = sanitize($_GET['type']   ?? '');
        $status  = sanitize($_GET['status'] ?? '');
        $reports = $this->model->getAll($type ?: null, $status ?: null);
        $stats   = $this->model->countByType();

        $this->view('admin.reports.index', compact('reports', 'stats', 'type', 'status') + ['title' => 'Reports']);
    }

    // ── Admin: review a report ───────────────────────────────
    public function review(?int $id): void
    {
        Auth::requireAdmin();
        CSRF::check();

        $status  = sanitize($_POST['status']  ?? '');
        $remarks = sanitize($_POST['remarks'] ?? '');

        if (!in_array($status, ['reviewed', 'resolved'])) {
            jsonResponse(['success' => false, 'message' => 'Invalid status.']);
        }

        $this->model->review($id, $status, $remarks, Auth::id());
        logActivity('REVIEW', 'reports', "Report #{$id} marked as {$status}");
        jsonResponse(['success' => true, 'message' => 'Report updated.']);
    }

    // ── Device Report ────────────────────────────────────────
    public function devices(): void
    {
        Auth::requireAdmin();
        $rows = $this->model->getDeviceReport();
        $this->view('admin.reports.devices', compact('rows') + ['title' => 'Device Report']);
    }

    // ── Assignment Report ────────────────────────────────────
    public function assignments(): void
    {
        Auth::requireAdmin();
        $from = sanitize($_GET['from'] ?? '');
        $to   = sanitize($_GET['to']   ?? '');
        $rows = $this->model->getAssignmentReport($from ?: null, $to ?: null);
        $this->view('admin.reports.assignments', compact('rows', 'from', 'to') + ['title' => 'Assignment Report']);
    }

    // ── Export Device Report as CSV (Excel-compatible) ───────
    public function exportdevicescsv(): void
    {
        Auth::requireAdmin();
        $rows = $this->model->getDeviceReport();

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="device_report_' . date('Ymd') . '.csv"');
        header('Pragma: no-cache');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['Asset Tag', 'Type', 'Brand', 'Model', 'Serial No.', 'Status', 'Purchase Date', 'Warranty Expiry', 'Assigned To', 'Assigned Date', 'Expected Return']);

        foreach ($rows as $row) {
            fputcsv($out, [
                $row['asset_tag'],
                $row['device_type'],
                $row['brand'],
                $row['model'],
                $row['serial_number'],
                ucfirst($row['status']),
                formatDate($row['purchase_date']),
                formatDate($row['warranty_expiry']),
                $row['assigned_to'] ?? 'N/A',
                formatDate($row['assigned_date']),
                formatDate($row['expected_return']),
            ]);
        }
        fclose($out);
        exit();
    }

    // ── Export Assignment Report as CSV ──────────────────────
    public function exportassignmentscsv(): void
    {
        Auth::requireAdmin();
        $from = sanitize($_GET['from'] ?? '');
        $to   = sanitize($_GET['to']   ?? '');
        $data = $this->model->getAssignmentReport($from ?: null, $to ?: null);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="assignment_report_' . date('Ymd') . '.csv"');

        $out = fopen('php://output', 'w');
        fputcsv($out, ['#', 'Asset Tag', 'Device Type', 'Brand', 'Model', 'Supervisor', 'Employee ID', 'Department', 'Assigned By', 'Assigned Date', 'Return Date', 'Status']);

        foreach ($data as $i => $row) {
            fputcsv($out, [
                $i + 1,
                $row['asset_tag'],
                $row['device_type'],
                $row['brand'],
                $row['model'],
                $row['supervisor_name'],
                $row['employee_id'],
                $row['department'],
                $row['assigned_by'],
                formatDateTime($row['assigned_date']),
                formatDateTime($row['actual_return_date']),
                ucwords(str_replace('_', ' ', $row['status'])),
            ]);
        }
        fclose($out);
        exit();
    }

    // ── Export PDF (HTML-to-print page) ─────────────────────
    public function exportpdf(): void
    {
        Auth::requireAdmin();
        $type = sanitize($_GET['type'] ?? 'devices');

        if ($type === 'assignments') {
            $from = sanitize($_GET['from'] ?? '');
            $to   = sanitize($_GET['to']   ?? '');
            $rows = $this->model->getAssignmentReport($from ?: null, $to ?: null);
            $title = 'Assignment Report';
        } else {
            $rows  = $this->model->getDeviceReport();
            $title = 'Device Report';
        }

        require APP_PATH . '/views/admin/reports/pdf.php';
        exit();
    }
}
