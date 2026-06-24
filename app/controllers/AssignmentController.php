<?php

require_once APP_PATH . '/controllers/BaseController.php';
require_once APP_PATH . '/models/AssignmentModel.php';
require_once APP_PATH . '/models/DeviceModel.php';
require_once APP_PATH . '/models/UserModel.php';
require_once APP_PATH . '/models/ReportModel.php';

class AssignmentController extends BaseController
{
    private AssignmentModel $model;
    private DeviceModel     $deviceModel;
    private UserModel       $userModel;

    public function __construct()
    {
        Auth::requireLogin();
        $this->model       = new AssignmentModel();
        $this->deviceModel = new DeviceModel();
        $this->userModel   = new UserModel();
    }

    // ── Admin: list all assignments ──────────────────────────
    public function index(): void
    {
        Auth::requireAdmin();
        $status      = sanitize($_GET['status'] ?? '');
        $assignments = $this->model->getAll($status ?: null);
        $stats       = $this->model->countByStatus();

        $this->view('admin.assignments.index', compact('assignments', 'stats', 'status') + ['title' => 'Assignments']);
    }

    // ── Admin: assign device form ────────────────────────────
    public function create(): void
    {
        Auth::requireAdmin();
        $devices     = $this->deviceModel->getAvailable();
        $supervisors = $this->userModel->getAllSupervisors();

        $this->view('admin.assignments.form', [
            'title'       => 'Assign Device',
            'devices'     => $devices,
            'supervisors' => $supervisors,
            'csrf_field'  => CSRF::field(),
        ]);
    }

    // ── Admin: store assignment ──────────────────────────────
    public function store(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=assignments');
        CSRF::check();

        $deviceId     = (int)($_POST['device_id']     ?? 0);
        $supervisorId = (int)($_POST['supervisor_id'] ?? 0);

        // Validate
        $device = $this->deviceModel->findById($deviceId);
        if (!$device || $device['status'] !== 'available') {
            $this->redirectWith('?page=assignments&action=create', 'error', 'Device is not available.');
        }
        if ($this->model->hasActiveAssignment($deviceId)) {
            $this->redirectWith('?page=assignments&action=create', 'error', 'Device already has an active assignment.');
        }

        $data = [
            'device_id'       => $deviceId,
            'supervisor_id'   => $supervisorId,
            'assigned_by'     => Auth::id(),
            'expected_return' => sanitize($_POST['expected_return'] ?? ''),
            'purpose'         => sanitize($_POST['purpose']         ?? ''),
            'admin_notes'     => sanitize($_POST['admin_notes']     ?? ''),
        ];

        $assignmentId = $this->model->create($data);
        $this->deviceModel->updateStatus($deviceId, 'assigned');

        logActivity('ASSIGN', 'assignments', "Device {$device['asset_tag']} assigned to supervisor #{$supervisorId}");
        notify($supervisorId, 'New Device Assigned', "Device {$device['brand']} {$device['model']} ({$device['asset_tag']}) has been assigned to you.", 'info', '?page=assignments&action=mydevices');

        $this->redirectWith('?page=assignments', 'success', 'Device assigned successfully!');
    }

    // ── Admin: view assignment detail ────────────────────────
    public function show(?int $id): void
    {
        Auth::requireAdmin();
        $assignment = $this->model->findById($id);
        if (!$assignment) $this->redirectWith('?page=assignments', 'error', 'Assignment not found.');

        $this->view('admin.assignments.show', compact('assignment') + ['title' => 'Assignment Detail', 'csrf_field' => CSRF::field()]);
    }

    // ── Admin: receive returned device ───────────────────────
    public function receive(?int $id): void
    {
        Auth::requireAdmin();
        CSRF::check();

        $assignment = $this->model->findById($id);
        if (!$assignment) {
            jsonResponse(['success' => false, 'message' => 'Assignment not found.'], 404);
        }

        $notes = sanitize($_POST['admin_notes'] ?? '');

        $this->model->updateStatus($id, 'returned', ['returned_to' => Auth::id(), 'admin_notes' => $notes]);
        $this->deviceModel->updateStatus((int)$assignment['device_id'], 'available');

        logActivity('RETURN', 'assignments', "Device {$assignment['asset_tag']} returned by {$assignment['supervisor_name']}");
        notify((int)$assignment['supervisor_id'], 'Return Confirmed', 'Your device return has been confirmed by admin.', 'success');

        jsonResponse(['success' => true, 'message' => 'Device return confirmed.']);
    }

    // ── Supervisor: view my devices ──────────────────────────
    public function mydevices(): void
    {
        Auth::requireSupervisor();
        $uid             = Auth::id();
        $activeDevices   = $this->model->getActiveBySupervisor($uid);
        $history         = $this->model->getHistoryBySupervisor($uid);

        $this->view('supervisor.mydevices', compact('activeDevices', 'history') + ['title' => 'My Devices']);
    }

    // ── Supervisor: confirm receipt ──────────────────────────
    public function confirm(?int $id): void
    {
        Auth::requireSupervisor();
        CSRF::check();

        $assignment = $this->model->findById($id);
        if (!$assignment || (int)$assignment['supervisor_id'] !== Auth::id()) {
            jsonResponse(['success' => false, 'message' => 'Not authorised.'], 403);
        }
        if ($assignment['status'] !== 'pending') {
            jsonResponse(['success' => false, 'message' => 'Assignment is not in pending state.']);
        }

        $this->model->updateStatus($id, 'confirmed');
        logActivity('CONFIRM', 'assignments', "Supervisor confirmed receipt of {$assignment['asset_tag']}");

        jsonResponse(['success' => true, 'message' => 'Receipt confirmed.']);
    }

    // ── Supervisor: request return ───────────────────────────
    public function requestreturn(?int $id): void
    {
        Auth::requireSupervisor();
        CSRF::check();

        $assignment = $this->model->findById($id);
        if (!$assignment || (int)$assignment['supervisor_id'] !== Auth::id()) {
            jsonResponse(['success' => false, 'message' => 'Not authorised.'], 403);
        }
        if (!in_array($assignment['status'], ['confirmed', 'pending'])) {
            jsonResponse(['success' => false, 'message' => 'Cannot request return at this stage.']);
        }

        $notes = sanitize($_POST['notes'] ?? '');
        $this->model->updateStatus($id, 'return_requested', ['supervisor_notes' => $notes]);

        logActivity('RETURN_REQUEST', 'assignments', "Supervisor requested return of {$assignment['asset_tag']}");

        // Notify all admins
        $db     = Database::getInstance();
        $admins = $db->fetchAll("SELECT id FROM users WHERE role = 'admin'");
        foreach ($admins as $admin) {
            notify((int)$admin['id'], 'Return Request', "{$assignment['supervisor_name']} requested to return {$assignment['asset_tag']}.", 'warning', '?page=assignments');
        }

        jsonResponse(['success' => true, 'message' => 'Return request submitted.']);
    }

    // ── Supervisor: report damage / lost (form) ──────────────
    public function report(?int $id): void
    {
        Auth::requireSupervisor();
        $assignment = $this->model->findById($id);
        if (!$assignment || (int)$assignment['supervisor_id'] !== Auth::id()) {
            $this->redirectWith('?page=assignments&action=mydevices', 'error', 'Not authorised.');
        }

        $this->view('supervisor.report', compact('assignment') + ['title' => 'Report Device', 'csrf_field' => CSRF::field()]);
    }

    // ── Supervisor: store damage/lost report ─────────────────
    public function storereport(?int $id): void
    {
        Auth::requireSupervisor();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=assignments&action=mydevices');
        CSRF::check();

        $assignment = $this->model->findById($id);
        if (!$assignment || (int)$assignment['supervisor_id'] !== Auth::id()) {
            $this->redirectWith('?page=assignments&action=mydevices', 'error', 'Not authorised.');
        }

        $type        = sanitize($_POST['report_type'] ?? '');
        $description = sanitize($_POST['description'] ?? '');

        if (!in_array($type, ['damaged', 'lost']) || empty($description)) {
            $this->redirectWith("?page=assignments&action=report&id={$id}", 'error', 'All fields required.');
        }

        $reportModel = new ReportModel();
        $reportModel->create([
            'assignment_id' => $id,
            'device_id'     => (int)$assignment['device_id'],
            'reported_by'   => Auth::id(),
            'report_type'   => $type,
            'description'   => $description,
        ]);

        // Update device status
        $this->deviceModel->updateStatus((int)$assignment['device_id'], $type);
        $this->model->updateStatus($id, $type);

        logActivity('REPORT', 'reports', "Supervisor reported {$type}: {$assignment['asset_tag']}");

        $db     = Database::getInstance();
        $admins = $db->fetchAll("SELECT id FROM users WHERE role = 'admin'");
        foreach ($admins as $admin) {
            notify((int)$admin['id'], 'Device Reported ' . ucfirst($type), "{$assignment['supervisor_name']} reported device {$assignment['asset_tag']} as {$type}.", 'danger', '?page=reports');
        }

        $this->redirectWith('?page=assignments&action=mydevices', 'success', 'Report submitted successfully.');
    }
}