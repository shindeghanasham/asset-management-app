<?php

/** Assignments List — Admin */ ?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-arrow-left-right me-2 text-primary"></i>Assignments</h2>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Assignments</li>
            </ol>
        </nav>
    </div>
    <a href="?page=assignments&action=create" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Assign Device
    </a>
</div>

<!-- Stats strip -->
<div class="row g-2 mb-3">
    <?php foreach (
        [
            ['pending',          'Pending',          'warning'],
            ['confirmed',        'Confirmed',        'success'],
            ['return_requested', 'Return Requested', 'info'],
            ['returned',         'Returned',         'secondary'],
        ] as [$k, $l, $c]
    ): ?>
        <div class="col-6 col-md-3">
            <a href="?page=assignments&status=<?= $k ?>" class="stat-card text-decoration-none d-flex py-2 px-3 small">
                <div>
                    <div class="stat-label" style="font-size:.6rem"><?= $l ?></div>
                    <div class="stat-value" style="font-size:1.4rem"><?= $stats[$k] ?></div>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-2">
        <form method="GET" class="d-flex gap-2 flex-wrap">
            <input type="hidden" name="page" value="assignments">
            <select name="status" class="form-select form-select-sm" style="width:180px">
                <option value="">All Statuses</option>
                <?php foreach (['pending', 'confirmed', 'return_requested', 'returned', 'damaged', 'lost'] as $s): ?>
                    <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucwords(str_replace('_', ' ', $s)) ?></option>
                <?php endforeach; ?>
            </select>
            <button class="btn btn-sm btn-outline-secondary" type="submit"><i class="bi bi-funnel"></i> Filter</button>
            <a href="?page=assignments" class="btn btn-sm btn-link text-muted">Clear</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Device</th>
                        <th>Supervisor</th>
                        <th>Dept</th>
                        <th>Assigned By</th>
                        <th>Assigned Date</th>
                        <th>Expected Return</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($assignments)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">No assignments found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($assignments as $i => $a): ?>
                            <tr>
                                <td class="text-muted small"><?= $a['id'] ?></td>
                                <td>
                                    <div class="fw-600"><?= htmlspecialchars($a['asset_tag']) ?></div>
                                    <div class="text-xs text-muted"><?= htmlspecialchars($a['brand']) ?> <?= htmlspecialchars($a['model']) ?></div>
                                </td>
                                <td>
                                    <div><?= htmlspecialchars($a['supervisor_name']) ?></div>
                                    <div class="text-xs text-muted"><?= htmlspecialchars($a['employee_id'] ?? '') ?></div>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($a['department'] ?? '—') ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($a['assigned_by_name']) ?></td>
                                <td class="small"><?= formatDate($a['assigned_date']) ?></td>
                                <td class="small"><?= formatDate($a['expected_return']) ?></td>
                                <td><?= statusBadge($a['status']) ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="?page=assignments&action=show&id=<?= $a['id'] ?>" class="btn btn-sm btn-outline-info" title="Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <?php if ($a['status'] === 'return_requested'): ?>
                                            <button class="btn btn-sm btn-outline-success btn-receive-device" data-id="<?= $a['id'] ?>" title="Receive Device">
                                                <i class="bi bi-box-arrow-in-down"></i>
                                            </button>
                                        <?php endif; ?>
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

<!-- Modals -->
<div class="modal fade" id="modalReceiveDevice" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Confirm Device Return</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formReceiveDevice">
                <div class="modal-body">
                    <input type="hidden" id="receiveAssignmentId">
                    <div class="mb-3">
                        <label class="form-label fw-600">Admin Notes (optional)</label>
                        <textarea id="receiveNotes" class="form-control" rows="3" placeholder="Device condition on return…"></textarea>
                    </div>
                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle me-1"></i>Confirming return will mark the device as <strong>Available</strong>.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-check-lg me-1"></i>Confirm Return</button>
                </div>
            </form>
        </div>
    </div>
</div>