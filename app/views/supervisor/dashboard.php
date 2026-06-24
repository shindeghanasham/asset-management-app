<?php

/**
 * Supervisor Dashboard View
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-speedometer2 me-2 text-primary"></i>My Dashboard</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item active">Welcome, <?= htmlspecialchars(Auth::name()) ?></li>
            </ol>
        </nav>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon blue"><i class="bi bi-phone"></i></div>
            <div>
                <div class="stat-label">Devices Assigned</div>
                <div class="stat-value text-primary"><?= count($activeAssignments) ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-label">Confirmed</div>
                <div class="stat-value text-success">
                    <?= count(array_filter($activeAssignments, fn($a) => $a['status'] === 'confirmed')) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-label">Pending Confirm</div>
                <div class="stat-value text-warning">
                    <?= count(array_filter($activeAssignments, fn($a) => $a['status'] === 'pending')) ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon teal"><i class="bi bi-clock-history"></i></div>
            <div>
                <div class="stat-label">Total History</div>
                <div class="stat-value"><?= count($assignmentHistory) ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">

    <!-- Active Assignments -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-phone me-2 text-primary"></i>My Active Devices</span>
                <a href="?page=assignments&action=mydevices" class="btn btn-sm btn-outline-primary">View All</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($activeAssignments)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size:2.5rem;opacity:.3"></i>
                        <div class="mt-2">No devices currently assigned to you.</div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Device</th>
                                    <th>Asset Tag</th>
                                    <th>Assigned Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($activeAssignments as $a): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-600"><?= htmlspecialchars($a['brand']) ?> <?= htmlspecialchars($a['model']) ?></div>
                                            <div class="text-xs text-muted"><?= htmlspecialchars($a['device_type']) ?></div>
                                        </td>
                                        <td><strong><?= htmlspecialchars($a['asset_tag']) ?></strong></td>
                                        <td class="small"><?= formatDate($a['assigned_date']) ?></td>
                                        <td><?= statusBadge($a['status']) ?></td>
                                        <td>
                                            <div class="d-flex gap-1">
                                                <?php if ($a['status'] === 'pending'): ?>
                                                    <button class="btn btn-sm btn-success btn-confirm-receipt" data-id="<?= $a['id'] ?>" title="Confirm Receipt">
                                                        <i class="bi bi-check-lg"></i>
                                                    </button>
                                                <?php endif; ?>
                                                <?php if (in_array($a['status'], ['confirmed', 'pending'])): ?>
                                                    <button class="btn btn-sm btn-outline-warning btn-request-return" data-id="<?= $a['id'] ?>" title="Request Return">
                                                        <i class="bi bi-arrow-return-left"></i>
                                                    </button>
                                                    <a href="?page=assignments&action=report&id=<?= $a['id'] ?>" class="btn btn-sm btn-outline-danger" title="Report Issue">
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
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Notifications & Quick Guide -->
    <div class="col-lg-4">

        <!-- Unread Notifications -->
        <?php if (!empty($notifications)): ?>
            <div class="card mb-3">
                <div class="card-header text-warning">
                    <i class="bi bi-bell-fill me-2"></i>New Notifications
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($notifications as $n): ?>
                        <div class="list-group-item py-2">
                            <div class="d-flex gap-2">
                                <i class="bi bi-circle-fill text-<?= $n['type'] ?>" style="font-size:.45rem;margin-top:.5rem;flex-shrink:0"></i>
                                <div>
                                    <div class="fw-600 small"><?= htmlspecialchars($n['title']) ?></div>
                                    <div class="text-xs text-muted"><?= htmlspecialchars($n['message']) ?></div>
                                    <div class="text-xs text-muted"><?= formatDateTime($n['created_at']) ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Quick Guide -->
        <div class="card">
            <div class="card-header"><i class="bi bi-lightbulb me-2 text-warning"></i>Quick Guide</div>
            <div class="card-body">
                <div class="d-flex gap-2 mb-3 align-items-start">
                    <div class="badge bg-warning text-dark p-2" style="font-size:.85rem;flex-shrink:0">1</div>
                    <div class="small"><strong>Confirm Receipt</strong><br>Click the green ✓ button when you physically receive a device.</div>
                </div>
                <div class="d-flex gap-2 mb-3 align-items-start">
                    <div class="badge bg-info p-2" style="font-size:.85rem;flex-shrink:0">2</div>
                    <div class="small"><strong>Request Return</strong><br>Click the ↩ button when you're ready to return the device to admin.</div>
                </div>
                <div class="d-flex gap-2 align-items-start">
                    <div class="badge bg-danger p-2" style="font-size:.85rem;flex-shrink:0">3</div>
                    <div class="small"><strong>Report Issue</strong><br>Click 🚩 to report a device as damaged or lost immediately.</div>
                </div>
            </div>
        </div>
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
                            placeholder="e.g. Task completed, audit finished, transferring to another team…"></textarea>
                    </div>
                    <div class="alert alert-warning py-2 small">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Your request will be sent to the admin for approval. Please physically return the device only after admin confirmation.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-send me-1"></i>Submit Request
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>