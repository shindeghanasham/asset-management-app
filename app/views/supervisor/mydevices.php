<?php

/**
 * Supervisor — My Devices View
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-phone me-2 text-primary"></i>My Devices</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">My Devices</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Active Devices -->
<div class="card mb-4">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-phone-fill me-2 text-primary"></i>Active Assignments</span>
        <span class="badge bg-primary"><?= count($activeDevices) ?></span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($activeDevices)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size:3rem;opacity:.25"></i>
                <div class="mt-2 fw-600">No active assignments</div>
                <div class="small">Devices assigned to you will appear here.</div>
            </div>
        <?php else: ?>

            <!-- Mobile Cards View (visible on small screens) -->
            <div class="d-md-none p-3">
                <?php foreach ($activeDevices as $a): ?>
                    <div class="card mb-3 border">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="fw-700"><?= htmlspecialchars($a['asset_tag']) ?></div>
                                    <div class="text-xs text-muted"><?= htmlspecialchars($a['device_type']) ?></div>
                                </div>
                                <?= statusBadge($a['status']) ?>
                            </div>
                            <div class="small mb-1"><strong><?= htmlspecialchars($a['brand']) ?> <?= htmlspecialchars($a['model']) ?></strong></div>
                            <div class="text-xs text-muted mb-2">S/N: <?= htmlspecialchars($a['serial_number']) ?></div>
                            <div class="text-xs text-muted mb-3">Assigned: <?= formatDate($a['assigned_date']) ?></div>
                            <div class="d-flex gap-2 flex-wrap">
                                <?php if ($a['status'] === 'pending'): ?>
                                    <button class="btn btn-success btn-sm btn-confirm-receipt" data-id="<?= $a['id'] ?>">
                                        <i class="bi bi-check-lg me-1"></i>Confirm Receipt
                                    </button>
                                <?php endif; ?>
                                <?php if (in_array($a['status'], ['confirmed', 'pending'])): ?>
                                    <button class="btn btn-warning btn-sm btn-request-return" data-id="<?= $a['id'] ?>">
                                        <i class="bi bi-arrow-return-left me-1"></i>Return
                                    </button>
                                    <a href="?page=assignments&action=report&id=<?= $a['id'] ?>" class="btn btn-danger btn-sm">
                                        <i class="bi bi-flag me-1"></i>Report Issue
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Table View (visible on md+) -->
            <div class="d-none d-md-block">
                <div class="table-responsive">
                    <table class="table table-hover datatable mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Asset Tag</th>
                                <th>Device</th>
                                <th>Serial No.</th>
                                <th>Assigned Date</th>
                                <th>Expected Return</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($activeDevices as $a): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($a['asset_tag']) ?></strong></td>
                                    <td>
                                        <div class="fw-600"><?= htmlspecialchars($a['brand']) ?> <?= htmlspecialchars($a['model']) ?></div>
                                        <div class="text-xs text-muted"><?= htmlspecialchars($a['device_type']) ?></div>
                                    </td>
                                    <td class="text-muted small"><?= htmlspecialchars($a['serial_number']) ?></td>
                                    <td class="small"><?= formatDate($a['assigned_date']) ?></td>
                                    <td class="small">
                                        <?php if ($a['expected_return']): ?>
                                            <?php
                                            $exp  = new DateTime($a['expected_return']);
                                            $now  = new DateTime();
                                            $late = $exp < $now && !in_array($a['status'], ['returned', 'damaged', 'lost']);
                                            ?>
                                            <span class="<?= $late ? 'text-danger fw-600' : '' ?>">
                                                <?= formatDate($a['expected_return']) ?>
                                                <?= $late ? ' <span class="badge bg-danger ms-1">Overdue</span>' : '' ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= statusBadge($a['status']) ?></td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <?php if ($a['status'] === 'pending'): ?>
                                                <button class="btn btn-sm btn-success btn-confirm-receipt" data-id="<?= $a['id'] ?>" title="Confirm Receipt">
                                                    <i class="bi bi-check-lg"></i> Confirm
                                                </button>
                                            <?php endif; ?>
                                            <?php if ($a['status'] === 'return_requested'): ?>
                                                <span class="badge bg-info py-2">Return Pending Admin</span>
                                            <?php endif; ?>
                                            <?php if (in_array($a['status'], ['confirmed', 'pending'])): ?>
                                                <button class="btn btn-sm btn-outline-warning btn-request-return" data-id="<?= $a['id'] ?>" title="Request Return">
                                                    <i class="bi bi-arrow-return-left"></i>
                                                </button>
                                                <a href="?page=assignments&action=report&id=<?= $a['id'] ?>"
                                                    class="btn btn-sm btn-outline-danger" title="Report Damage/Lost">
                                                    <i class="bi bi-flag"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Assignment History -->
<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <span><i class="bi bi-clock-history me-2 text-muted"></i>Assignment History</span>
        <span class="badge bg-secondary"><?= count($history) ?></span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($history)): ?>
            <div class="text-center py-4 text-muted small">No history yet.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover datatable mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Asset Tag</th>
                            <th>Device</th>
                            <th>Assigned Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $i => $h): ?>
                            <tr>
                                <td class="text-muted small"><?= $h['id'] ?></td>
                                <td><strong><?= htmlspecialchars($h['asset_tag']) ?></strong></td>
                                <td>
                                    <div><?= htmlspecialchars($h['brand']) ?> <?= htmlspecialchars($h['model']) ?></div>
                                    <div class="text-xs text-muted"><?= htmlspecialchars($h['device_type']) ?></div>
                                </td>
                                <td class="small"><?= formatDateTime($h['assigned_date']) ?></td>
                                <td class="small"><?= formatDateTime($h['actual_return_date']) ?></td>
                                <td><?= statusBadge($h['status']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Modals -->
<div class="modal fade" id="modalRequestReturn" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-arrow-return-left me-2 text-warning"></i>Request Device Return</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formRequestReturn">
                <div class="modal-body">
                    <input type="hidden" id="returnAssignmentId">
                    <div class="mb-3">
                        <label class="form-label fw-600">Reason for Return</label>
                        <textarea id="returnNotes" class="form-control" rows="3"
                            placeholder="Reason for returning the device…"></textarea>
                    </div>
                    <div class="alert alert-warning py-2 small">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Admin will be notified. Please physically return the device only after admin approval.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-send me-1"></i>Submit Return Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>