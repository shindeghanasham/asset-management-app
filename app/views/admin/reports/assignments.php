<?php

/**
 * Assignment Report View — Admin
 * Uses $rows (not $data) to avoid conflict with extract() in BaseController
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-file-earmark-text me-2 text-primary"></i>Assignment Report</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="?page=reports">Reports</a></li>
                <li class="breadcrumb-item active">Assignment Report</li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <a href="?page=reports&action=exportassignmentscsv&from=<?= urlencode($from ?? '') ?>&to=<?= urlencode($to ?? '') ?>"
            class="btn btn-success btn-sm">
            <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
        </a>
        <a href="?page=reports&action=exportpdf&type=assignments&from=<?= urlencode($from ?? '') ?>&to=<?= urlencode($to ?? '') ?>"
            target="_blank" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
    </div>
</div>

<!-- Date Range Filter -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <input type="hidden" name="page" value="reports">
            <input type="hidden" name="action" value="assignments">
            <div class="col-md-3">
                <label class="form-label fw-600 small">From Date</label>
                <input type="date" name="from" class="form-control form-control-sm"
                    value="<?= htmlspecialchars($from ?? '') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-600 small">To Date</label>
                <input type="date" name="to" class="form-control form-control-sm"
                    value="<?= htmlspecialchars($to ?? '') ?>">
            </div>
            <div class="col-md-3">
                <button class="btn btn-sm btn-primary w-100" type="submit">
                    <i class="bi bi-search me-1"></i>Generate Report
                </button>
            </div>
            <?php if (!empty($from) || !empty($to)): ?>
                <div class="col-md-2">
                    <a href="?page=reports&action=assignments" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-x me-1"></i>Clear
                    </a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<?php if (!empty($from) || !empty($to)): ?>
    <div class="alert alert-info py-2 small mb-3">
        <i class="bi bi-calendar-range me-2"></i>
        Showing assignments
        <?= !empty($from) ? ' from <strong>' . htmlspecialchars(formatDate($from)) . '</strong>' : '' ?>
        <?= !empty($to)   ? ' to <strong>'   . htmlspecialchars(formatDate($to))   . '</strong>' : '' ?>
        — <strong><?= count($rows) ?></strong> records found.
    </div>
<?php endif; ?>

<!-- Status Summary Badges -->
<?php
$statusCounts = [];
foreach ($rows as $r) {
    $s = $r['status'] ?? 'unknown';
    $statusCounts[$s] = ($statusCounts[$s] ?? 0) + 1;
}
$badgeColors = [
    'pending'          => 'warning',
    'confirmed'        => 'success',
    'return_requested' => 'info',
    'returned'         => 'secondary',
    'damaged'          => 'danger',
    'lost'             => 'dark',
];
?>
<?php if (!empty($statusCounts)): ?>
    <div class="d-flex flex-wrap gap-2 mb-4">
        <?php foreach ($statusCounts as $s => $cnt): ?>
            <span class="badge bg-<?= $badgeColors[$s] ?? 'secondary' ?> py-2 px-3" style="font-size:.8rem">
                <?= ucwords(str_replace('_', ' ', $s)) ?>: <?= $cnt ?>
            </span>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2"></i>Assignment Records</span>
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
                        <th>Device</th>
                        <th>Supervisor</th>
                        <th>Emp ID</th>
                        <th>Department</th>
                        <th>Assigned By</th>
                        <th>Assigned Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($rows)): ?>
                        <tr>
                            <td colspan="11" class="text-center text-muted py-5">
                                <i class="bi bi-search" style="font-size:2rem;opacity:.3"></i>
                                <div class="mt-2">No assignments found for the selected period.</div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($rows as $i => $row): ?>
                            <tr>
                                <td class="text-muted small"><?= $row['id'] ?? ($i + 1) ?></td>
                                <td><strong><?= htmlspecialchars($row['asset_tag'] ?? '') ?></strong></td>
                                <td>
                                    <span class="chip chip-<?= ($row['device_type'] ?? '') === 'Laptop' ? 'laptop' : 'scanner' ?>">
                                        <?= ($row['device_type'] ?? '') === 'Laptop' ? '💻' : '📱' ?>
                                    </span>
                                </td>
                                <td>
                                    <?= htmlspecialchars($row['brand'] ?? '') ?>
                                    <?= htmlspecialchars($row['model'] ?? '') ?>
                                </td>
                                <td><?= htmlspecialchars($row['supervisor_name'] ?? '—') ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($row['employee_id'] ?? '—') ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($row['department'] ?? '—') ?></td>
                                <td class="text-muted small"><?= htmlspecialchars($row['assigned_by'] ?? '—') ?></td>
                                <td class="small"><?= formatDateTime($row['assigned_date'] ?? null) ?></td>
                                <td class="small">
                                    <?= !empty($row['actual_return_date'])
                                        ? formatDateTime($row['actual_return_date'])
                                        : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td><?= statusBadge($row['status'] ?? 'unknown') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>