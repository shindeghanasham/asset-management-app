<?php

/** Supervisor Form (Add / Edit) */ ?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-person-gear me-2 text-primary"></i><?= htmlspecialchars($title) ?></h2>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=supervisors">Supervisors</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars($title) ?></li>
            </ol>
        </nav>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $e): ?><div><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="card">
    <div class="card-header"><?= $supervisor && isset($supervisor['id']) ? 'Edit Supervisor' : 'New Supervisor' ?></div>
    <div class="card-body">
        <form method="POST" action="?page=supervisors&action=<?= $supervisor && isset($supervisor['id']) ? 'update&id=' . (int)$supervisor['id'] : 'store' ?>">
            <?= $csrf_field ?>

            <h6 class="text-muted text-uppercase fw-600 small mb-3">Personal Information</h6>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label fw-600">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($supervisor['name'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($supervisor['email'] ?? '') ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600">Phone</label>
                    <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($supervisor['phone'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600"><?= $supervisor && isset($supervisor['id']) ? 'New Password (leave blank to keep current)' : 'Password *' ?></label>
                    <input type="password" name="password" class="form-control" <?= !($supervisor && isset($supervisor['id'])) ? 'required' : '' ?> minlength="8">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActive" value="1"
                            <?= ($supervisor['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label fw-600" for="isActive">Account Active</label>
                    </div>
                </div>
            </div>

            <h6 class="text-muted text-uppercase fw-600 small mb-3">Work Details</h6>
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label fw-600">Employee ID <span class="text-danger">*</span></label>
                    <input type="text" name="employee_id" class="form-control" value="<?= htmlspecialchars($supervisor['employee_id'] ?? '') ?>" placeholder="EMP-001" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-600">Department</label>
                    <input type="text" name="department" class="form-control" value="<?= htmlspecialchars($supervisor['department'] ?? '') ?>" placeholder="Warehouse">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-600">Designation</label>
                    <input type="text" name="designation" class="form-control" value="<?= htmlspecialchars($supervisor['designation'] ?? '') ?>" placeholder="Floor Supervisor">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-600">Location</label>
                    <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($supervisor['location'] ?? '') ?>" placeholder="Mumbai Hub">
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i><?= $supervisor && isset($supervisor['id']) ? 'Save Changes' : 'Add Supervisor' ?>
                </button>
                <a href="?page=supervisors" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>