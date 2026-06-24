<?php

require_once APP_PATH . '/controllers/BaseController.php';
require_once APP_PATH . '/models/DeviceModel.php';

class DeviceController extends BaseController
{
    private DeviceModel $model;

    public function __construct()
    {
        Auth::requireLogin();
        $this->model = new DeviceModel();
    }

    // ── List ─────────────────────────────────────────────────
    public function index(): void
    {
        Auth::requireAdmin();
        $status  = sanitize($_GET['status'] ?? '');
        $type    = sanitize($_GET['type'] ?? '');
        $devices = $this->model->getAll($status ?: null, $type ?: null);
        $stats   = $this->model->countByStatus();

        $this->view('admin.devices.index', compact('devices', 'stats', 'status', 'type') + ['title' => 'Devices']);
    }

    // ── Create form ──────────────────────────────────────────
    public function create(): void
    {
        Auth::requireAdmin();
        $this->view('admin.devices.form', ['title' => 'Add Device', 'device' => null, 'csrf_field' => CSRF::field()]);
    }

    // ── Store ────────────────────────────────────────────────
    public function store(): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=devices');
        CSRF::check();

        $data = [
            'device_type'    => sanitize($_POST['device_type'] ?? ''),
            'brand'          => sanitize($_POST['brand'] ?? ''),
            'model'          => sanitize($_POST['model'] ?? ''),
            'serial_number'  => sanitize($_POST['serial_number'] ?? ''),
            'asset_tag'      => sanitize($_POST['asset_tag'] ?? ''),
            'purchase_date'  => sanitize($_POST['purchase_date'] ?? ''),
            'warranty_expiry'=> sanitize($_POST['warranty_expiry'] ?? ''),
            'condition_notes'=> sanitize($_POST['condition_notes'] ?? ''),
            'created_by'     => Auth::id(),
        ];

        // Validation
        $errors = $this->validate($data);

        if ($this->model->serialExists($data['serial_number'])) {
            $errors[] = 'Serial number already exists.';
        }
        if ($this->model->assetTagExists($data['asset_tag'])) {
            $errors[] = 'Asset tag already exists.';
        }

        if (!empty($errors)) {
            $this->view('admin.devices.form', ['title' => 'Add Device', 'device' => $data, 'errors' => $errors, 'csrf_field' => CSRF::field()]);
            return;
        }

        $id = $this->model->create($data);
        $this->generateQR($id);
        logActivity('CREATE', 'devices', "Added device: {$data['asset_tag']}");
        $this->redirectWith('?page=devices', 'success', 'Device added successfully!');
    }

    // ── Edit form ────────────────────────────────────────────
    public function edit(?int $id): void
    {
        Auth::requireAdmin();
        $device = $this->model->findById($id);
        if (!$device) $this->redirectWith('?page=devices', 'error', 'Device not found.');

        $this->view('admin.devices.form', ['title' => 'Edit Device', 'device' => $device, 'csrf_field' => CSRF::field()]);
    }

    // ── Update ───────────────────────────────────────────────
    public function update(?int $id): void
    {
        Auth::requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('?page=devices');
        CSRF::check();

        $device = $this->model->findById($id);
        if (!$device) $this->redirectWith('?page=devices', 'error', 'Device not found.');

        $data = [
            'device_type'    => sanitize($_POST['device_type'] ?? ''),
            'brand'          => sanitize($_POST['brand'] ?? ''),
            'model'          => sanitize($_POST['model'] ?? ''),
            'serial_number'  => sanitize($_POST['serial_number'] ?? ''),
            'asset_tag'      => sanitize($_POST['asset_tag'] ?? ''),
            'purchase_date'  => sanitize($_POST['purchase_date'] ?? ''),
            'warranty_expiry'=> sanitize($_POST['warranty_expiry'] ?? ''),
            'condition_notes'=> sanitize($_POST['condition_notes'] ?? ''),
        ];

        $errors = $this->validate($data);
        if ($this->model->serialExists($data['serial_number'], $id))  $errors[] = 'Serial number already in use.';
        if ($this->model->assetTagExists($data['asset_tag'], $id))    $errors[] = 'Asset tag already in use.';

        if (!empty($errors)) {
            $this->view('admin.devices.form', ['title' => 'Edit Device', 'device' => array_merge($device, $data), 'errors' => $errors, 'csrf_field' => CSRF::field()]);
            return;
        }

        $this->model->update($id, $data);
        logActivity('UPDATE', 'devices', "Updated device: {$data['asset_tag']}");
        $this->redirectWith('?page=devices', 'success', 'Device updated successfully!');
    }

    // ── Delete ───────────────────────────────────────────────
    public function delete(?int $id): void
    {
        Auth::requireAdmin();
        CSRF::check();

        $device = $this->model->findById($id);
        if (!$device) {
            jsonResponse(['success' => false, 'message' => 'Device not found.'], 404);
        }

        if (!$this->model->delete($id)) {
            jsonResponse(['success' => false, 'message' => 'Cannot delete: device has active assignments.']);
        }

        logActivity('DELETE', 'devices', "Deleted device: {$device['asset_tag']}");
        jsonResponse(['success' => true, 'message' => 'Device deleted.']);
    }

    // ── View detail ──────────────────────────────────────────
    public function show(?int $id): void
    {
        Auth::requireAdmin();
        $device = $this->model->findById($id);
        if (!$device) $this->redirectWith('?page=devices', 'error', 'Device not found.');

        $db      = Database::getInstance();
        $history = $db->fetchAll(
            "SELECT a.*, u.name AS supervisor_name, s.employee_id
             FROM assignments a
             JOIN users u ON u.id = a.supervisor_id
             LEFT JOIN supervisors s ON s.user_id = u.id
             WHERE a.device_id = ? ORDER BY a.created_at DESC",
            [$id]
        );

        $this->view('admin.devices.show', compact('device', 'history') + ['title' => 'Device Details']);
    }

    // ── Update status (AJAX) ─────────────────────────────────
    public function status(?int $id): void
    {
        Auth::requireAdmin();
        CSRF::check();

        $status = sanitize($_POST['status'] ?? '');
        $allowed = ['available', 'damaged', 'lost', 'maintenance'];
        if (!in_array($status, $allowed)) {
            jsonResponse(['success' => false, 'message' => 'Invalid status.']);
        }

        $this->model->updateStatus($id, $status);
        logActivity('STATUS', 'devices', "Device #{$id} status changed to {$status}");
        jsonResponse(['success' => true, 'message' => 'Status updated.']);
    }

    // ── Private: generate QR code ────────────────────────────
    private function generateQR(int $deviceId): void
    {
        $device = $this->model->findById($deviceId);
        if (!$device) return;

        // QR content: JSON with device info
        $content = json_encode([
            'id'            => $device['id'],
            'asset_tag'     => $device['asset_tag'],
            'serial_number' => $device['serial_number'],
            'device_type'   => $device['device_type'],
            'brand'         => $device['brand'],
            'model'         => $device['model'],
        ]);

        // Use Google Charts API to generate QR (no external library required)
        $filename = 'QR_' . $device['asset_tag'] . '.png';
        $path     = QR_CODE_PATH . '/' . $filename;

        if (!is_dir(QR_CODE_PATH)) {
            mkdir(QR_CODE_PATH, 0755, true);
        }

        $url = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($content);

        // Save QR code image
        $imgData = @file_get_contents($url);
        if ($imgData) {
            file_put_contents($path, $imgData);
            $this->model->updateQRCode($deviceId, 'uploads/qrcodes/' . $filename);
        }
    }

    // ── Regenerate QR ────────────────────────────────────────
    // public function generateqr(?int $id): void
    // {
    //     Auth::requireAdmin();
    //     $this->generateQR($id);
    //     jsonResponse(['success' => true, 'message' => 'QR code generated.']);
    // }

    // ── Private: validation ──────────────────────────────────
    private function validate(array $data): array
    {
        $errors = [];
        $types  = ['Laptop', 'Zebra Scanner'];

        if (!in_array($data['device_type'], $types)) $errors[] = 'Invalid device type.';
        if (empty($data['brand']))                    $errors[] = 'Brand is required.';
        if (empty($data['model']))                    $errors[] = 'Model is required.';
        if (empty($data['serial_number']))            $errors[] = 'Serial number is required.';
        if (empty($data['asset_tag']))                $errors[] = 'Asset tag is required.';

        return $errors;
    }
}