<?php

/** Device Form View (Add / Edit) */ ?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-laptop me-2 text-primary"></i><?= htmlspecialchars($title) ?></h2>
        <nav>
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=devices">Devices</a></li>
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
    <div class="card-header"><?= $device ? 'Edit Device #' . (int)$device['id'] : 'New Device' ?></div>
    <div class="card-body">
        <form method="POST" action="?page=devices&action=<?= $device && isset($device['id']) ? 'update&id=' . (int)$device['id'] : 'store' ?>">
            <?= $csrf_field ?>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-600">Device Type <span class="text-danger">*</span></label>
                    <select name="device_type" class="form-select" required>
                        <option value="">— Select Type —</option>
                        <?php foreach (['Laptop', 'Zebra Scanner'] as $t): ?>
                            <option value="<?= $t ?>" <?= ($device['device_type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600">Brand <span class="text-danger">*</span></label>
                    <input type="text" name="brand" class="form-control" value="<?= htmlspecialchars($device['brand'] ?? '') ?>" placeholder="Dell, HP, Zebra…" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600">Model <span class="text-danger">*</span></label>
                    <input type="text" name="model" class="form-control" value="<?= htmlspecialchars($device['model'] ?? '') ?>" placeholder="Latitude 5520, TC52…" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600">Serial Number <span class="text-danger">*</span></label>
                    <input type="text" name="serial_number" class="form-control" value="<?= htmlspecialchars($device['serial_number'] ?? '') ?>" placeholder="SN-XXXX-XXXX" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600">Asset Tag <span class="text-danger">*</span></label>
                    <input type="text" name="asset_tag" class="form-control" value="<?= htmlspecialchars($device['asset_tag'] ?? '') ?>" placeholder="STS-LAP-001" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600">Purchase Date</label>
                    <input type="date" name="purchase_date" class="form-control" value="<?= htmlspecialchars($device['purchase_date'] ?? '') ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-600">Warranty Expiry</label>
                    <input type="date" name="warranty_expiry" class="form-control" value="<?= htmlspecialchars($device['warranty_expiry'] ?? '') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label fw-600">Condition Notes</label>
                    <textarea name="condition_notes" class="form-control" rows="3" placeholder="Any physical condition notes, accessories included, etc."><?= htmlspecialchars($device['condition_notes'] ?? '') ?></textarea>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-2"></i><?= $device && isset($device['id']) ? 'Save Changes' : 'Add Device' ?>
                </button>
                <a href="?page=devices" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>