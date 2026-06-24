<?php

/**
 * Assignment Form View — Assign Device to Supervisor
 * Admin only
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-arrow-right-circle me-2 text-primary"></i>Assign Device</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="?page=assignments">Assignments</a></li>
                <li class="breadcrumb-item active">Assign Device</li>
            </ol>
        </nav>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        <?php foreach ($errors as $e): ?>
            <div><?= htmlspecialchars($e) ?></div>
        <?php endforeach; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <i class="bi bi-clipboard-plus me-2 text-primary"></i>Assignment Details
            </div>
            <div class="card-body">
                <form method="POST" action="?page=assignments&action=store" id="assignForm">
                    <?= $csrf_field ?>

                    <!-- Device Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-600">Select Device <span class="text-danger">*</span></label>
                        <?php if (empty($devices)): ?>
                            <div class="alert alert-warning py-2 small">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                No available devices. <a href="?page=devices&action=create">Add a device</a> first.
                            </div>
                        <?php else: ?>
                            <select name="device_id" class="form-select" id="deviceSelect" required>
                                <option value="">— Select Available Device —</option>
                                <?php foreach ($devices as $d): ?>
                                    <option value="<?= $d['id'] ?>"
                                        data-type="<?= htmlspecialchars($d['device_type']) ?>"
                                        data-brand="<?= htmlspecialchars($d['brand']) ?>"
                                        data-model="<?= htmlspecialchars($d['model']) ?>"
                                        data-serial="<?= htmlspecialchars($d['serial_number']) ?>"
                                        data-tag="<?= htmlspecialchars($d['asset_tag']) ?>">
                                        [<?= htmlspecialchars($d['asset_tag']) ?>] <?= htmlspecialchars($d['device_type']) ?> — <?= htmlspecialchars($d['brand']) ?> <?= htmlspecialchars($d['model']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                    </div>

                    <!-- Device Info Preview -->
                    <div id="devicePreview" class="mb-4" style="display:none;">
                        <div class="card border-primary bg-light">
                            <div class="card-body py-3">
                                <div class="row g-2 text-sm">
                                    <div class="col-6 col-md-3">
                                        <div class="text-xs text-muted text-uppercase fw-600">Type</div>
                                        <div id="previewType" class="fw-600 mt-1">—</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="text-xs text-muted text-uppercase fw-600">Brand / Model</div>
                                        <div id="previewBrand" class="fw-600 mt-1">—</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="text-xs text-muted text-uppercase fw-600">Asset Tag</div>
                                        <div id="previewTag" class="fw-600 mt-1">—</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="text-xs text-muted text-uppercase fw-600">Serial No.</div>
                                        <div id="previewSerial" class="fw-600 mt-1">—</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Supervisor Selection -->
                    <div class="mb-4">
                        <label class="form-label fw-600">Select Supervisor <span class="text-danger">*</span></label>
                        <?php if (empty($supervisors)): ?>
                            <div class="alert alert-warning py-2 small">
                                <i class="bi bi-exclamation-triangle me-1"></i>
                                No supervisors found. <a href="?page=supervisors&action=create">Add a supervisor</a> first.
                            </div>
                        <?php else: ?>
                            <select name="supervisor_id" class="form-select" id="supervisorSelect" required>
                                <option value="">— Select Supervisor —</option>
                                <?php foreach ($supervisors as $s): ?>
                                    <option value="<?= $s['id'] ?>"
                                        data-emp="<?= htmlspecialchars($s['employee_id'] ?? '') ?>"
                                        data-dept="<?= htmlspecialchars($s['department'] ?? '') ?>"
                                        data-loc="<?= htmlspecialchars($s['location'] ?? '') ?>">
                                        <?= htmlspecialchars($s['name']) ?>
                                        <?php if ($s['employee_id']): ?>(<?= htmlspecialchars($s['employee_id']) ?>)<?php endif; ?>
                                        <?php if ($s['department']): ?>— <?= htmlspecialchars($s['department']) ?><?php endif; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        <?php endif; ?>
                    </div>

                    <!-- Supervisor Info Preview -->
                    <div id="supervisorPreview" class="mb-4" style="display:none;">
                        <div class="card border-success bg-light">
                            <div class="card-body py-3">
                                <div class="row g-2 text-sm">
                                    <div class="col-6 col-md-4">
                                        <div class="text-xs text-muted text-uppercase fw-600">Employee ID</div>
                                        <div id="previewEmp" class="fw-600 mt-1">—</div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="text-xs text-muted text-uppercase fw-600">Department</div>
                                        <div id="previewDept" class="fw-600 mt-1">—</div>
                                    </div>
                                    <div class="col-6 col-md-4">
                                        <div class="text-xs text-muted text-uppercase fw-600">Location</div>
                                        <div id="previewLoc" class="fw-600 mt-1">—</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-600">Expected Return Date</label>
                            <input type="date" name="expected_return" class="form-control"
                                min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                            <div class="form-text">Optional. Leave blank for open-ended assignments.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-600">Purpose / Project</label>
                            <input type="text" name="purpose" class="form-control"
                                placeholder="e.g. Stock audit — Mumbai Hub">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-600">Admin Notes</label>
                            <textarea name="admin_notes" class="form-control" rows="3"
                                placeholder="Internal notes about this assignment (not visible to supervisor)…"></textarea>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4"
                            <?= (empty($devices) || empty($supervisors)) ? 'disabled' : '' ?>>
                            <i class="bi bi-send me-2"></i>Assign Device
                        </button>
                        <a href="?page=assignments" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header"><i class="bi bi-info-circle me-2 text-info"></i>Assignment Workflow</div>
            <div class="card-body">
                <ol class="ps-3 small text-muted">
                    <li class="mb-2">Admin assigns device → status becomes <span class="badge bg-warning text-dark">Pending</span></li>
                    <li class="mb-2">Supervisor receives device and confirms → <span class="badge bg-success">Confirmed</span></li>
                    <li class="mb-2">Supervisor requests return → <span class="badge bg-info">Return Requested</span></li>
                    <li class="mb-2">Admin receives and approves → <span class="badge bg-secondary">Returned</span></li>
                </ol>
                <hr>
                <div class="small text-muted">
                    <i class="bi bi-bell me-1"></i>Supervisor will receive a notification once assigned.
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="bi bi-bar-chart me-2 text-primary"></i>Availability Summary</div>
            <div class="card-body">
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="small">Available Devices</span>
                    <span class="badge bg-success"><?= count($devices) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1 border-bottom">
                    <span class="small">Active Supervisors</span>
                    <span class="badge bg-primary"><?= count($supervisors) ?></span>
                </div>
                <div class="d-flex justify-content-between py-1">
                    <span class="small">Today's Date</span>
                    <span class="small text-muted"><?= date('d M Y') ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Device preview on selection
    document.getElementById('deviceSelect')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const preview = document.getElementById('devicePreview');
        if (!this.value) {
            preview.style.display = 'none';
            return;
        }
        document.getElementById('previewType').textContent = opt.dataset.type || '—';
        document.getElementById('previewBrand').textContent = (opt.dataset.brand || '') + ' ' + (opt.dataset.model || '');
        document.getElementById('previewTag').textContent = opt.dataset.tag || '—';
        document.getElementById('previewSerial').textContent = opt.dataset.serial || '—';
        preview.style.display = 'block';
    });

    // Supervisor preview on selection
    document.getElementById('supervisorSelect')?.addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const preview = document.getElementById('supervisorPreview');
        if (!this.value) {
            preview.style.display = 'none';
            return;
        }
        document.getElementById('previewEmp').textContent = opt.dataset.emp || '—';
        document.getElementById('previewDept').textContent = opt.dataset.dept || '—';
        document.getElementById('previewLoc').textContent = opt.dataset.loc || '—';
        preview.style.display = 'block';
    });
</script>