<?php

/**
 * Profile View — Admin & Supervisor
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-person-circle me-2 text-primary"></i>My Profile</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Profile</li>
            </ol>
        </nav>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php foreach ($errors as $e): ?><div><i class="bi bi-exclamation-circle me-1"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">

    <!-- Left: Profile Card -->
    <div class="col-lg-4">
        <div class="card text-center">
            <div class="card-body py-4">
                <div class="mx-auto mb-3 rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-700"
                    style="width:80px;height:80px;font-size:2rem">
                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                </div>
                <h5 class="fw-700 mb-1"><?= htmlspecialchars($user['name']) ?></h5>
                <div class="text-muted small mb-2"><?= htmlspecialchars($user['email']) ?></div>
                <span class="badge bg-<?= $user['role'] === 'admin' ? 'danger' : 'primary' ?> px-3 py-2">
                    <i class="bi bi-<?= $user['role'] === 'admin' ? 'shield-fill' : 'person-badge' ?> me-1"></i>
                    <?= ucfirst($user['role']) ?>
                </span>

                <hr class="my-3">

                <div class="row g-2 text-start">
                    <div class="col-12">
                        <div class="text-xs text-muted text-uppercase fw-600">Phone</div>
                        <div class="small mt-1"><?= htmlspecialchars($user['phone'] ?? '—') ?></div>
                    </div>
                    <?php if (!empty($user['employee_id'])): ?>
                        <div class="col-12 mt-2">
                            <div class="text-xs text-muted text-uppercase fw-600">Employee ID</div>
                            <div class="small mt-1"><?= htmlspecialchars($user['employee_id']) ?></div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="text-xs text-muted text-uppercase fw-600">Department</div>
                            <div class="small mt-1"><?= htmlspecialchars($user['department'] ?? '—') ?></div>
                        </div>
                        <div class="col-12 mt-2">
                            <div class="text-xs text-muted text-uppercase fw-600">Location</div>
                            <div class="small mt-1"><?= htmlspecialchars($user['location'] ?? '—') ?></div>
                        </div>
                    <?php endif; ?>
                    <div class="col-12 mt-2">
                        <div class="text-xs text-muted text-uppercase fw-600">Last Login</div>
                        <div class="small mt-1"><?= formatDateTime($user['last_login']) ?></div>
                    </div>
                    <div class="col-12 mt-2">
                        <div class="text-xs text-muted text-uppercase fw-600">Member Since</div>
                        <div class="small mt-1"><?= formatDate($user['created_at']) ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right: Edit Form -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Profile</div>
            <div class="card-body">
                <form method="POST" action="?page=profile&action=update">
                    <?= $csrf_field ?>

                    <h6 class="text-muted text-uppercase fw-600 small mb-3">Basic Information</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-600">Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control"
                                value="<?= htmlspecialchars($user['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Email Address</label>
                            <input type="email" class="form-control"
                                value="<?= htmlspecialchars($user['email']) ?>" disabled>
                            <div class="form-text">Contact admin to change your email.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Phone Number</label>
                            <input type="text" name="phone" class="form-control"
                                value="<?= htmlspecialchars($user['phone'] ?? '') ?>"
                                placeholder="+91 98765 43210">
                        </div>
                    </div>

                    <hr>
                    <h6 class="text-muted text-uppercase fw-600 small mb-3 mt-4">Change Password</h6>
                    <div class="alert alert-light border small py-2 mb-3">
                        <i class="bi bi-info-circle me-1 text-primary"></i>
                        Leave blank to keep your current password. Minimum 8 characters.
                    </div>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-600">Current Password</label>
                            <input type="password" name="current_password" class="form-control" placeholder="••••••••">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600">New Password</label>
                            <input type="password" name="new_password" class="form-control"
                                id="newPassword" placeholder="Min 8 characters">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-600">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirmPassword" placeholder="Repeat password">
                            <div class="form-text text-danger d-none" id="pwMismatch">Passwords do not match</div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary px-4" id="btnSaveProfile">
                            <i class="bi bi-save me-2"></i>Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
    // Real-time password match check
    const newPass = document.getElementById('newPassword');
    const confPass = document.getElementById('confirmPassword');
    const mismatch = document.getElementById('pwMismatch');

    function checkPasswords() {
        if (confPass.value && newPass.value !== confPass.value) {
            mismatch.classList.remove('d-none');
            confPass.classList.add('is-invalid');
        } else {
            mismatch.classList.add('d-none');
            confPass.classList.remove('is-invalid');
        }
    }

    newPass?.addEventListener('input', checkPasswords);
    confPass?.addEventListener('input', checkPasswords);

    document.getElementById('btnSaveProfile')?.addEventListener('click', function(e) {
        if (newPass.value && newPass.value !== confPass.value) {
            e.preventDefault();
            showToast('Passwords do not match.', 'danger');
        }
    });
</script>