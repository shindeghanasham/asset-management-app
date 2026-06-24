<?php

/** Device Detail / Show View */ ?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-laptop me-2 text-primary"></i><?= htmlspecialchars($device['asset_tag']) ?></h2>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=devices">Devices</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($device['asset_tag']) ?></li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="?page=devices&action=edit&id=<?= $device['id'] ?>" class="btn btn-warning btn-sm">
            <i class="bi bi-pencil me-1"></i>Edit
        </a>
        <?php if ($device['status'] === 'available'): ?>
            <a href="?page=assignments&action=create" class="btn btn-primary btn-sm">
                <i class="bi bi-arrow-right-circle me-1"></i>Assign
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="row g-3">
    <!-- Device Info -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Device Information</div>
            <div class="card-body">
                <div class="row g-3">
                    <?php
                    $fields = [
                        ['Device Type',    $device['device_type']],
                        ['Brand',          $device['brand']],
                        ['Model',          $device['model']],
                        ['Serial Number',  $device['serial_number']],
                        ['Asset Tag',      $device['asset_tag']],
                        ['Status',         statusBadge($device['status'])],
                        ['Purchase Date',  formatDate($device['purchase_date'])],
                        ['Warranty Expiry', formatDate($device['warranty_expiry'])],
                        ['Added By',       $device['created_by_name']],
                        ['Added On',       formatDateTime($device['created_at'])],
                    ];
                    foreach ($fields as [$label, $val]):
                    ?>
                        <div class="col-md-4">
                            <div class="text-xs text-muted text-uppercase fw-600"><?= $label ?></div>
                            <div class="mt-1"><?= is_string($val) ? htmlspecialchars($val) : $val ?></div>
                        </div>
                    <?php endforeach; ?>
                    <?php if ($device['condition_notes']): ?>
                        <div class="col-12">
                            <div class="text-xs text-muted text-uppercase fw-600">Condition Notes</div>
                            <div class="mt-1"><?= nl2br(htmlspecialchars($device['condition_notes'])) ?></div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Assignment History -->
        <div class="card mt-3">
            <div class="card-header"><i class="bi bi-clock-history me-2"></i>Assignment History</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Supervisor</th>
                                <th>Emp ID</th>
                                <th>Assigned</th>
                                <th>Returned</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($history)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Never assigned.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($history as $h): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($h['supervisor_name']) ?></td>
                                        <td class="text-muted small"><?= htmlspecialchars($h['employee_id'] ?? '—') ?></td>
                                        <td class="small"><?= formatDate($h['assigned_date']) ?></td>
                                        <td class="small"><?= formatDateTime($h['actual_return_date']) ?></td>
                                        <td><?= statusBadge($h['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- QR Code -->
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-header">QR Code</div>
            <div class="card-body">
                <?php if ($device['qr_code_path']): ?>
                    <img src="<?= APP_URL ?>/<?= $device['qr_code_path'] ?>" class="img-fluid mb-2" style="max-width:200px;border-radius:8px">
                    <div>
                        <a href="<?= APP_URL ?>/<?= $device['qr_code_path'] ?>" download class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download me-1"></i>Download
                        </a>
                        <button class="btn btn-sm btn-outline-secondary btn-gen-qr ms-1" data-id="<?= $device['id'] ?>">
                            <i class="bi bi-arrow-clockwise me-1"></i>Regenerate
                        </button>
                    </div>
                <?php else: ?>
                    <div class="text-muted mb-3">No QR code generated yet.</div>
                    <button class="btn btn-primary btn-gen-qr" data-id="<?= $device['id'] ?>">
                        <i class="bi bi-qr-code me-1"></i>Generate QR
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <!-- Warranty Status Card -->
        <?php $ws = warrantyStatus($device['warranty_expiry']); ?>
        <div class="card mt-3">
            <div class="card-header">Warranty Status</div>
            <div class="card-body text-center">
                <?php if ($ws === 'valid'): ?>
                    <i class="bi bi-shield-check text-success" style="font-size:2.5rem"></i>
                    <div class="fw-600 text-success mt-2">Valid</div>
                <?php elseif ($ws === 'expiring'): ?>
                    <i class="bi bi-exclamation-triangle text-warning" style="font-size:2.5rem"></i>
                    <div class="fw-600 text-warning mt-2">Expiring Soon</div>
                <?php else: ?>
                    <i class="bi bi-x-octagon text-danger" style="font-size:2.5rem"></i>
                    <div class="fw-600 text-danger mt-2">Expired</div>
                <?php endif; ?>
                <div class="text-muted small mt-1">Expires: <?= formatDate($device['warranty_expiry']) ?></div>
            </div>
        </div>
    </div>
</div>