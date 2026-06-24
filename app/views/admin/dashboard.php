<?php

/**
 * Admin Dashboard View
 */
?>

<!-- Page Header -->
<div class="page-header">
    <div>
        <h2><i class="bi bi-speedometer2 me-2 text-primary"></i>Dashboard</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item active">Overview</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary btn-sm" id="btnOpenQR">
            <i class="bi bi-qr-code-scan me-1"></i>Scan QR
        </button>
        <a href="?page=devices&action=create" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i>Add Device
        </a>
    </div>
</div>

<!-- ── Stat Cards Row ─────────────────────────────────────────
     xs:  2 cols  (col-6)
     sm:  3 cols  (col-sm-4)
     md:  3 cols  (col-md-4)
     lg:  6 cols  (col-lg-2)
     xl:  6 cols  (col-xl-2)
──────────────────────────────────────────────────────────── -->
<div class="row g-3 mb-4 stat-row">

    <!-- Total Devices -->
    <div class="col-6 col-sm-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-collection"></i></div>
            <div class="stat-body">
                <div class="stat-label">Total Devices</div>
                <div class="stat-value"><?= $deviceStats['total'] ?></div>
            </div>
        </div>
    </div>

    <!-- Available -->
    <div class="col-6 col-sm-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
            <div class="stat-body">
                <div class="stat-label">Available</div>
                <div class="stat-value text-success"><?= $deviceStats['available'] ?></div>
            </div>
        </div>
    </div>

    <!-- Assigned -->
    <div class="col-6 col-sm-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-arrow-left-right"></i></div>
            <div class="stat-body">
                <div class="stat-label">Assigned</div>
                <div class="stat-value text-primary"><?= $deviceStats['assigned'] ?></div>
            </div>
        </div>
    </div>

    <!-- Damaged -->
    <div class="col-6 col-sm-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-tools"></i></div>
            <div class="stat-body">
                <div class="stat-label">Damaged</div>
                <div class="stat-value text-danger"><?= $deviceStats['damaged'] ?></div>
            </div>
        </div>
    </div>

    <!-- Lost -->
    <div class="col-6 col-sm-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-icon dark"><i class="bi bi-x-circle"></i></div>
            <div class="stat-body">
                <div class="stat-label">Lost</div>
                <div class="stat-value"><?= $deviceStats['lost'] ?></div>
            </div>
        </div>
    </div>

    <!-- Maintenance -->
    <div class="col-6 col-sm-4 col-lg-2">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-wrench"></i></div>
            <div class="stat-body">
                <div class="stat-label">Maintenance</div>
                <div class="stat-value text-warning"><?= $deviceStats['maintenance'] ?></div>
            </div>
        </div>
    </div>

</div>

<!-- ── Second row ─────────────────────────────────────────── -->
<div class="row g-3 mb-4">

    <!-- Recent Assignments -->
    <div class="col-lg-7">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-clock-history me-2 text-primary"></i>Recent Assignments</span>
                <a href="?page=assignments" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Device</th>
                                <th>Assigned To</th>
                                <th>Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentActivity)): ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No recent activity.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recentActivity as $a): ?>
                                    <tr>
                                        <td>
                                            <span class="chip chip-<?= $a['device_type'] === 'Laptop' ? 'laptop' : 'scanner' ?> me-1">
                                                <?= $a['device_type'] === 'Laptop' ? '💻' : '📱' ?>
                                            </span>
                                            <strong><?= htmlspecialchars($a['asset_tag']) ?></strong>
                                        </td>
                                        <td><?= htmlspecialchars($a['supervisor_name']) ?></td>
                                        <td class="text-xs"><?= formatDate($a['assigned_date']) ?></td>
                                        <td><?= statusBadge($a['status']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Device Breakdown & Warranty Alerts -->
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header">
                <i class="bi bi-pie-chart me-2 text-primary"></i>Device Breakdown
            </div>
            <div class="card-body">
                <?php if (empty($devicesByType)): ?>
                    <p class="text-muted small text-center mb-0">No devices found.</p>
                <?php else: ?>
                    <?php foreach ($devicesByType as $t): ?>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-600 small"><?= htmlspecialchars($t['device_type']) ?></span>
                            <span class="text-muted" style="font-size:.76rem">
                                <?= (int)$t['cnt'] ?> total &middot;
                                <span class="text-success fw-600"><?= (int)$t['available'] ?></span> free
                            </span>
                        </div>
                        <div class="progress mb-3" style="height:7px;border-radius:6px">
                            <div class="progress-bar bg-primary"
                                style="width:<?= $t['cnt'] > 0 ? round($t['available'] / $t['cnt'] * 100) : 0 ?>%;border-radius:6px">
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Warranty Alerts -->
        <?php if (!empty($expiringWarranty)): ?>
            <div class="card">
                <div class="card-header" style="color:#f39c12">
                    <i class="bi bi-exclamation-triangle me-2"></i>Warranty Expiring Soon
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <?php foreach (array_slice($expiringWarranty, 0, 4) as $d): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-2 px-3">
                                <div>
                                    <div class="fw-600 small"><?= htmlspecialchars($d['asset_tag']) ?></div>
                                    <div class="text-xs text-muted">
                                        <?= htmlspecialchars($d['brand']) ?> <?= htmlspecialchars($d['model']) ?>
                                    </div>
                                </div>
                                <span class="badge bg-warning text-dark">
                                    <?= formatDate($d['warranty_expiry']) ?>
                                </span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        <?php endif; ?>
    </div>

</div>

<!-- ── Activity Log ────────────────────────────────────────── -->
<div class="card">
    <div class="card-header">
        <i class="bi bi-activity me-2 text-primary"></i>Recent Activity Log
    </div>
    <div class="card-body">
        <?php if (empty($recentLogs)): ?>
            <p class="text-muted text-center mb-0">No activity yet.</p>
        <?php else: ?>
            <?php foreach ($recentLogs as $log): ?>
                <div class="activity-item">
                    <div class="activity-dot"></div>
                    <div class="flex-1">
                        <span class="fw-600">
                            <?= htmlspecialchars($log['user_name'] ?? 'System') ?>
                        </span>
                        <span class="badge bg-light text-dark ms-1 text-xs">
                            <?= htmlspecialchars($log['module']) ?>
                        </span>
                        <span class="ms-1"><?= htmlspecialchars($log['description']) ?></span>
                        <div class="text-xs text-muted mt-1">
                            <?= formatDateTime($log['created_at']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<!-- ── QR Scanner Modal ───────────────────────────────────── -->
<div class="modal fade" id="modalQRScanner" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-qr-code-scan me-2"></i>Scan QR Code
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <video id="qrScannerVideo"></video>
                <p class="text-muted small mt-2">Point camera at a device QR code</p>
            </div>
        </div>
    </div>
</div>