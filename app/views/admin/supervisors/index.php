<?php

/** Supervisors List — Admin */ ?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-people me-2 text-primary"></i>Supervisors</h2>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Supervisors</li>
            </ol>
        </nav>
    </div>
    <a href="?page=supervisors&action=create" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Add Supervisor
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover datatable mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Employee ID</th>
                        <th>Department</th>
                        <th>Location</th>
                        <th>Active Assignments</th>
                        <th>Status</th>
                        <th>Last Login</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($supervisors)): ?>
                        <tr>
                            <td colspan="9" class="text-center text-muted py-5">No supervisors found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($supervisors as $i => $s): ?>
                            <tr>
                                <td class="text-muted small"><?= $i + 1 ?></td>
                                <td>
                                    <div class="fw-600"><?= htmlspecialchars($s['name']) ?></div>
                                    <div class="text-xs text-muted"><?= htmlspecialchars($s['email']) ?></div>
                                </td>
                                <td><?= htmlspecialchars($s['employee_id'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($s['department'] ?? '—') ?></td>
                                <td><?= htmlspecialchars($s['location'] ?? '—') ?></td>
                                <td>
                                    <span class="badge bg-<?= $s['active_assignments'] > 0 ? 'primary' : 'secondary' ?>">
                                        <?= $s['active_assignments'] ?> devices
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-<?= $s['is_active'] ? 'success' : 'danger' ?>">
                                        <?= $s['is_active'] ? 'Active' : 'Inactive' ?>
                                    </span>
                                </td>
                                <td class="text-xs text-muted"><?= $s['last_login'] ? formatDateTime($s['last_login']) : 'Never' ?></td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="?page=supervisors&action=edit&id=<?= $s['id'] ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger btn-delete"
                                            data-url="?page=supervisors&action=delete&id=<?= $s['id'] ?>"
                                            data-name="<?= htmlspecialchars($s['name']) ?>" title="Delete">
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