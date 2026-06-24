<?php

/**
 * Device Report View — Admin
 * Uses $rows (not $data) to avoid conflict with extract() in BaseController
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-file-earmark-bar-graph me-2 text-primary"></i>Device Report</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="?page=reports">Reports</a></li>
                <li class="breadcrumb-item active">Device Report</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="?page=reports&action=exportdevicescsv" class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
        <a href="?page=reports&action=exportpdf&type=devices" target="_blank" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
    </div>
</div>

<!-- Summary Cards -->
<?php
$byStatus = [];
foreach ($rows as $row) {
    $s = $row['status'] ?? 'unknown';
    $byStatus[$s] = ($byStatus[$s] ?? 0) + 1;
}
$statDefs = [
    ['available',   'Available',   'green',  'check-circle'],
    ['assigned',    'Assigned',    'blue',   'arrow-left-right'],
    ['damaged',     'Damaged',     'red',    'tools'],
    ['lost',        'Lost',        'dark',   'x-circle'],
    ['maintenance', 'Maintenance', 'orange', 'wrench'],
];
?>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-collection"></i></div>
            <div>
                <div class="stat-label">Total</div>
                <div class="stat-value"><?= count($rows) ?></div>
            </div>
        </div>
    </div>
    <?php foreach ($statDefs as [$key, $label, $color, $icon]): ?>
        <div class="col-6 col-md-2">
            <div class="stat-card">
                <div class="stat-icon <?= $color ?>"><i class="bi bi-<?= $icon ?>"></i></div>
                <div>
                    <div class="stat-label"><?= $label ?></div>
                    <div class="stat-value"><?= $byStatus[$key] ?? 0 ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2"></i>All Devices — <?= date('d M Y') ?></span>
        <span class="badge bg-secondary"><?= count($rows) ?> records</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Asset Tag</th>
                        <th>Type</th>
                        <th>Brand / Model</th>
                        <th>Serial No.</th>
                        <th>Status</th>
                        <th>Purchase Date</th>
                        <th>Warranty Expiry</th>
                        <th>Assigned To</th>
                        <th>Assigned Date</th>
                        <th>Expected Return</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-5">No devices found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $i => $row): ?>
                            <tr>
                                <td class="text-muted small"><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($row['asset_tag'] ?? '') ?></strong></td>
                                <td>
                                    <span class="chip chip-<?= ($row['device_type'] ?? '') === 'Laptop' ? 'laptop' : 'scanner' ?>">
                                        <?= ($row['device_type'] ?? '') === 'Laptop' ? '💻' : '📱' ?>
                                        <?= htmlspecialchars($row['device_type'] ?? '') ?>
                                    </span>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['brand'] ?? '') ?>
                                    <span class="text-muted"><?= htmlspecialchars($row['model'] ?? '') ?></span>
                                </td>
                                <td class="small text-muted"><?= htmlspecialchars($row['serial_number'] ?? '') ?></td>
                                <td><?= statusBadge($row['status'] ?? 'unknown') ?></td>
                                <td class="small"><?= formatDate($row['purchase_date'] ?? null) ?></td>
                                <td>
                                    <?php $ws = warrantyStatus($row['warranty_expiry'] ?? null); ?>
                                    <span class="ws-<?= $ws ?> small fw-600">
                                        <?= formatDate($row['warranty_expiry'] ?? null) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($row['assigned_to'] ?? '—') ?></td>
                                <td class="small"><?= formatDate($row['assigned_date'] ?? null) ?></td>
                                <td class="small"><?= formatDate($row['expected_return'] ?? null) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>