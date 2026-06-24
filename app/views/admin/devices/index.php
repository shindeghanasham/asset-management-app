<?php

/** Device List View — Admin */ ?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-laptop me-2 text-primary"></i>Devices</h2>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Devices</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary btn-sm" id="btnOpenQR"><i class="bi bi-qr-code-scan me-1"></i>Scan QR</button>
        <a href="?page=devices&action=create" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-1"></i>Add Device</a>
    </div>
</div>

<!-- Stats strip -->
<div class="row g-2 mb-3">
    <?php
    $statDefs = [
        ['total',       'Total',       'blue',   'collection'],
        ['available',   'Available',   'green',  'check-circle'],
        ['assigned',    'Assigned',    'teal',   'arrow-left-right'],
        ['damaged',     'Damaged',     'red',    'tools'],
        ['lost',        'Lost',        'dark',   'x-circle'],
        ['maintenance', 'Maintenance', 'orange', 'wrench'],
    ];
    foreach ($statDefs as [$key, $label, $color, $icon]):
    ?>
        <div class="col-6 col-md-4 col-lg-2">
            <a href="?page=devices&status=<?= $key === 'total' ? '' : $key ?>" class="stat-card text-decoration-none d-flex py-2 px-3">
                <div class="stat-icon <?= $color ?> me-2" style="width:36px;height:36px;font-size:.9rem;border-radius:8px">
                    <i class="bi bi-<?= $icon ?>"></i>
                </div>
                <div>
                    <div class="stat-label" style="font-size:.6rem"><?= $label ?></div>
                    <div class="stat-value" style="font-size:1.3rem"><?= $stats[$key] ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Filter bar -->
<div class="card mb-3">
    <div class="card-body py-2 d-flex flex-wrap gap-2 align-items-center">
        <form method="GET" class="d-flex flex-wrap gap-2 align-items-center w-100">
            <input type="hidden" name="page" value="devices">
            <select name="type" class="form-select form-select-sm" style="width:160px">
                <option value="">All Types</option>
                <option value="Laptop" <?= $type === 'Laptop'        ? 'selected' : '' ?>>Laptop</option>
                <option value="Zebra Scanner" <?= $type === 'Zebra Scanner' ? 'selected' : '' ?>>Zebra Scanner</option>
            </select>
            <select name="status" class="form-select form-select-sm" style="width:160px">
                <option value="">All Statuses</option>
                <?php foreach (['available', 'assigned', 'damaged', 'lost', 'maintenance'] as $s): ?>
                    <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            <a href="?page=devices" class="btn btn-sm btn-link text-muted">Clear</a>
        </form>
    </div>
</div>

<!-- Devices Table -->
<div class="card">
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
                        <th>Purchase Date</th>
                        <th>Warranty</th>
                        <th>Status</th>
                        <th>QR</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($devices)): ?>
                        <tr>
                            <td colspan="10" class="text-center text-muted py-5">No devices found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($devices as $i => $d): ?>
                            <tr>
                                <td class="text-muted small"><?= $i + 1 ?></td>
                                <td><strong><?= htmlspecialchars($d['asset_tag']) ?></strong></td>
                                <td>
                                    <span class="chip chip-<?= $d['device_type'] === 'Laptop' ? 'laptop' : 'scanner' ?>">
                                        <?= $d['device_type'] === 'Laptop' ? '💻' : '📱' ?> <?= htmlspecialchars($d['device_type']) ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($d['brand']) ?> <span class="text-muted"><?= htmlspecialchars($d['model']) ?></span></td>
                                <td class="small"><?= htmlspecialchars($d['serial_number']) ?></td>
                                <td class="small"><?= formatDate($d['purchase_date']) ?></td>
                                <td>
                                    <?php $ws = warrantyStatus($d['warranty_expiry']); ?>
                                    <span class="ws-<?= $ws ?> small fw-600">
                                        <i class="bi bi-<?= $ws === 'valid' ? 'shield-check' : ($ws === 'expiring' ? 'exclamation-triangle' : 'x-octagon') ?>"></i>
                                        <?= formatDate($d['warranty_expiry']) ?>
                                    </span>
                                </td>
                                <td>
                                    <select class="form-select form-select-sm select-device-status" data-id="<?= $d['id'] ?>" style="width:110px">
                                        <?php foreach (['available', 'assigned', 'damaged', 'lost', 'maintenance'] as $s): ?>
                                            <option value="<?= $s ?>" <?= $d['status'] === $s ? 'selected' : '' ?> <?= $d['status'] === 'assigned' && $s !== 'assigned' ? 'disabled' : '' ?>>
                                                <?= ucfirst($s) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td>
                                    <?php if ($d['qr_code_path']): ?>
                                        <a href="<?= APP_URL ?>/<?= $d['qr_code_path'] ?>" target="_blank" title="View QR">
                                            <img src="<?= APP_URL ?>/<?= $d['qr_code_path'] ?>" style="width:32px;height:32px;border-radius:4px">
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-xs btn-outline-secondary btn-gen-qr" data-id="<?= $d['id'] ?>" title="Generate QR">
                                            <i class="bi bi-qr-code"></i>
                                        </button>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="?page=devices&action=show&id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-info" title="View">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="?page=devices&action=edit&id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger btn-delete"
                                            data-url="?page=devices&action=delete&id=<?= $d['id'] ?>"
                                            data-name="<?= htmlspecialchars($d['asset_tag']) ?>" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- QR Scanner Modal -->
<div class="modal fade" id="modalQRScanner" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-qr-code-scan me-2"></i>Scan QR Code</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <video id="qrScannerVideo"></video>
                <p class="text-muted small mt-2">Point camera at device QR code to open device details</p>
            </div>
        </div>
    </div>
</div>