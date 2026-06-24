<?php
/**
 * QR Controller
 * Handles QR code generation and device lookup by QR scan.
 */

require_once APP_PATH . '/controllers/BaseController.php';
require_once APP_PATH . '/models/DeviceModel.php';

class QRController extends BaseController
{
    private DeviceModel $model;

    public function __construct()
    {
        Auth::requireLogin();
        $this->model = new DeviceModel();
    }

    /**
     * Look up a device by asset tag or serial number.
     * Called via AJAX after QR decode.
     * GET ?page=qr&action=lookup&q=STS-LAP-001
     */
    public function lookup(): void
    {
        $query  = sanitize($_GET['q'] ?? '');
        if (empty($query)) {
            jsonResponse(['success' => false, 'message' => 'No query provided.']);
        }

        // Try to parse JSON from QR content first
        $decoded = json_decode($query, true);
        if (isset($decoded['asset_tag'])) {
            $query = $decoded['asset_tag'];
        } elseif (isset($decoded['serial_number'])) {
            $query = $decoded['serial_number'];
        }

        $device = $this->model->findBySerialOrTag($query);

        if (!$device) {
            jsonResponse(['success' => false, 'message' => 'Device not found for: ' . htmlspecialchars($query)]);
        }

        jsonResponse([
            'success' => true,
            'device'  => [
                'id'            => $device['id'],
                'asset_tag'     => $device['asset_tag'],
                'serial_number' => $device['serial_number'],
                'device_type'   => $device['device_type'],
                'brand'         => $device['brand'],
                'model'         => $device['model'],
                'status'        => $device['status'],
                'url'           => APP_URL . '?page=devices&action=show&id=' . $device['id'],
            ],
        ]);
    }

    /**
     * Generate QR code for a device.
     * POST ?page=qr&action=generate&id=5
     */
    public function generate(?int $id): void
    {
        Auth::requireAdmin();

        $device = $this->model->findById($id);
        if (!$device) {
            jsonResponse(['success' => false, 'message' => 'Device not found.'], 404);
        }

        $content  = json_encode([
            'id'            => $device['id'],
            'asset_tag'     => $device['asset_tag'],
            'serial_number' => $device['serial_number'],
            'device_type'   => $device['device_type'],
            'brand'         => $device['brand'],
            'model'         => $device['model'],
        ]);

        $filename = 'QR_' . preg_replace('/[^A-Za-z0-9\-_]/', '_', $device['asset_tag']) . '.png';
        $path     = QR_CODE_PATH . '/' . $filename;

        if (!is_dir(QR_CODE_PATH)) {
            mkdir(QR_CODE_PATH, 0755, true);
        }

        $url     = 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=' . urlencode($content);
        $imgData = @file_get_contents($url);

        if (!$imgData) {
            jsonResponse(['success' => false, 'message' => 'Failed to generate QR code. Check internet connectivity.']);
        }

        file_put_contents($path, $imgData);
        $relativePath = 'uploads/qrcodes/' . $filename;
        $this->model->updateQRCode($id, $relativePath);

        logActivity('QR_GENERATE', 'qr', "QR code generated for device: {$device['asset_tag']}");

        jsonResponse([
            'success' => true,
            'message' => 'QR code generated successfully.',
            'path'    => APP_URL . '/' . $relativePath,
        ]);
    }

    /**
     * Download a QR code image directly.
     * GET ?page=qr&action=download&id=5
     */
    public function download(?int $id): void
    {
        Auth::requireAdmin();

        $device = $this->model->findById($id);
        if (!$device || empty($device['qr_code_path'])) {
            Session::flash('error', 'QR code not found for this device.');
            redirect('?page=devices&action=show&id=' . $id);
        }

        $fullPath = ROOT_PATH . '/public/' . $device['qr_code_path'];
        if (!file_exists($fullPath)) {
            Session::flash('error', 'QR code file not found on disk.');
            redirect('?page=devices&action=show&id=' . $id);
        }

        $filename = 'QR_' . $device['asset_tag'] . '.png';
        header('Content-Type: image/png');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit();
    }
}