<?php

/**
 * Reports Index — Damage & Lost Reports (Admin)
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Damage &amp; Lost Reports</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Reports</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="?page=reports&action=devices" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-file-earmark-bar-graph me-1"></i>Device Report
        </a>
        <a href="?page=reports&action=assignments" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-file-earmark-text me-1"></i>Assignment Report
        </a>
    </div>
</div>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon red"><i class="bi bi-tools"></i></div>
            <div>
                <div class="stat-label">Damage Reports</div>
                <div class="stat-value text-danger"><?= $stats['damaged'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon dark"><i class="bi bi-x-circle"></i></div>
            <div>
                <div class="stat-label">Lost Reports</div>
                <div class="stat-value"><?= $stats['lost'] ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon orange"><i class="bi bi-hourglass-split"></i></div>
            <div>
                <div class="stat-label">Open Reports</div>
                <div class="stat-value text-warning">
                    <?php
                    $open = 0;
                    foreach ($reports as $r) {
                        if ($r['status'] === 'open') $open++;
                    }
                    echo $open;
                    ?>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon green"><i class="bi bi-check-circle"></i></div>
            <div>
                <div class="stat-label">Resolved</div>
                <div class="stat-value text-success">
                    <?php
                    $resolved = 0;
                    foreach ($reports as $r) {
                        if ($r['status'] === 'resolved') $resolved++;
                    }
                    echo $resolved;
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2 flex-wrap align-items-center">
            <input type="hidden" name="page" value="reports">
            <select name="type" class="form-select form-select-sm" style="width:160px">
                <option value="">All Types</option>
                <option value="damaged" <?= $type === 'damaged' ? 'selected' : '' ?>>Damaged</option>
                <option value="lost" <?= $type === 'lost'    ? 'selected' : '' ?>>Lost</option>
            </select>
            <select name="status" class="form-select form-select-sm" style="width:160px">
                <option value="">All Statuses</option>
                <option value="open" <?= $status === 'open'     ? 'selected' : '' ?>>Open</option>
                <option value="reviewed" <?= $status === 'reviewed' ? 'selected' : '' ?>>Reviewed</option>
                <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Resolved</option>
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            <a href="?page=reports" class="btn btn-sm btn-link text-muted">Clear</a>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Device</th>
                        <th>Reported By</th>
                        <th>Description</th>
                        <th>Report Status</th>
                        <th>Reviewed By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reports)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-check-circle text-success" style="font-size:2rem"></i>
                                <div class="mt-2">No reports found. All devices accounted for!</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($reports as $i => $r): ?>
                            <tr>
                                <td class="text-muted small"><?= $i + 1 ?></td>
                                <td>
                                    <?php if ($r['report_type'] === 'damaged'): ?>
                                        <span class="badge bg-danger"><i class="bi bi-tools me-1"></i>Damaged</span>
                                    <?php else: ?>
                                        <span class="badge bg-dark"><i class="bi bi-x-circle me-1"></i>Lost</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-600"><?= htmlspecialchars($r['asset_tag']) ?></div>
                                    <div class="text-xs text-muted"><?= htmlspecialchars($r['brand']) ?> <?= htmlspecialchars($r['model']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($r['reported_by_name']) ?></td>
                                <td>
                                    <span title="<?= htmlspecialchars($r['description']) ?>">
                                        <?= htmlspecialchars(truncate($r['description'], 50)) ?>
                                    </span>
                                </td>
                                <td><?= statusBadge($r['status']) ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($r['reviewed_by_name'] ?? '—') ?></td>
                                <td class="text-xs text-muted"><?= formatDate($r['created_at']) ?></td>
                                <td>
                                    <?php if ($r['status'] !== 'resolved'): ?>
                                        <button class="btn btn-sm btn-outline-primary btn-review-report" data-id="<?= $r['id'] ?>" title="Review">
                                            <i class="bi bi-clipboard-check"></i>
                                        </button>
                                    <?php else: ?>
                                        <span class="text-muted small">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Review Report Modal -->
<div class="modal fade" id="modalReviewReport" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-clipboard-check me-2 text-primary"></i>Review Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formReviewReport">
                <div class="modal-body">
                    <input type="hidden" id="reviewReportId">
                    <div class="mb-3">
                        <label class="form-label fw-600">Update Status <span class="text-danger">*</span></label>
                        <select id="reviewStatus" class="form-select" required>
                            <option value="reviewed">Reviewed — Under investigation</option>
                            <option value="resolved">Resolved — Case closed</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-600">Admin Remarks</label>
                        <textarea id="reviewRemarks" class="form-control" rows="4"
                            placeholder="Steps taken, outcome, insurance details, replacement status…"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Save Review
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>