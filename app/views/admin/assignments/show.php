<?php

/**
 * Assignment Detail View — Admin
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-file-earmark-text me-2 text-primary"></i>Assignment #<?= $assignment['id'] ?></h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="?page=assignments">Assignments</a></li>
                <li class="breadcrumb-item active">#<?= $assignment['id'] ?></li>
            </ol>
        </nav>
    </div>
    <div class="d-flex gap-2">
        <?php if ($assignment['status'] === 'return_requested'): ?>
            <button class="btn btn-success btn-sm btn-receive-device" data-id="<?= $assignment['id'] ?>">
                <i class="bi bi-box-arrow-in-down me-1"></i>Receive Device
            </button>
        <?php endif; ?>
        <a href="?page=assignments" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Back
        </a>
    </div>
</div>

<!-- Status Banner -->
<div class="alert alert-<?php
                        $map = ['pending' => 'warning', 'confirmed' => 'success', 'return_requested' => 'info', 'returned' => 'secondary', 'damaged' => 'danger', 'lost' => 'dark'];
                        echo $map[$assignment['status']] ?? 'secondary';
                        ?> d-flex align-items-center gap-2 mb-4">
    <i class="bi bi-circle-fill" style="font-size:.6rem"></i>
    <span class="fw-600">Status: <?= ucwords(str_replace('_', ' ', $assignment['status'])) ?></span>
    <?php if ($assignment['status'] === 'return_requested' && $assignment['supervisor_notes']): ?>
        &nbsp;—&nbsp;<span class="small">Supervisor note: "<?= htmlspecialchars($assignment['supervisor_notes']) ?>"</span>
    <?php endif; ?>
</div>

<div class="row g-4">
    <!-- Left: Device + Assignment Info -->
    <div class="col-lg-7">

        <!-- Device Card -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-laptop me-2 text-primary"></i>Device Information</div>
            <div class="card-body">
                <div class="row g-3">
                    <?php
                    $fields = [
                        ['Asset Tag',     $assignment['asset_tag']],
                        ['Device Type',   $assignment['device_type']],
                        ['Brand / Model', $assignment['brand'] . ' ' . $assignment['model']],
                        ['Serial Number', $assignment['serial_number']],
                    ];
                    foreach ($fields as [$label, $val]):
                    ?>
                        <div class="col-6">
                            <div class="text-xs text-muted text-uppercase fw-600"><?= $label ?></div>
                            <div class="mt-1 fw-600"><?= htmlspecialchars($val) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($assignment['qr_code_path']): ?>
                    <div class="mt-3 pt-3 border-top">
                        <a href="<?= APP_URL ?>/<?= $assignment['qr_code_path'] ?>" target="_blank">
                            <img src="<?= APP_URL ?>/<?= $assignment['qr_code_path'] ?>"
                                style="width:70px;height:70px;border-radius:8px;border:1px solid #eee">
                        </a>
                        <span class="ms-2 text-xs text-muted align-middle">Device QR Code</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Assignment Details -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-clipboard-data me-2 text-primary"></i>Assignment Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-xs text-muted text-uppercase fw-600">Assigned By</div>
                        <div class="mt-1"><?= htmlspecialchars($assignment['assigned_by_name']) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-xs text-muted text-uppercase fw-600">Assigned Date</div>
                        <div class="mt-1"><?= formatDateTime($assignment['assigned_date']) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-xs text-muted text-uppercase fw-600">Expected Return</div>
                        <div class="mt-1"><?= formatDate($assignment['expected_return']) ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-xs text-muted text-uppercase fw-600">Actual Return</div>
                        <div class="mt-1"><?= formatDateTime($assignment['actual_return_date']) ?></div>
                    </div>
                    <?php if ($assignment['purpose']): ?>
                        <div class="col-12">
                            <div class="text-xs text-muted text-uppercase fw-600">Purpose / Project</div>
                            <div class="mt-1"><?= htmlspecialchars($assignment['purpose']) ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($assignment['confirmed_at']): ?>
                        <div class="col-6">
                            <div class="text-xs text-muted text-uppercase fw-600">Confirmed At</div>
                            <div class="mt-1"><?= formatDateTime($assignment['confirmed_at']) ?></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($assignment['return_requested_at']): ?>
                        <div class="col-6">
                            <div class="text-xs text-muted text-uppercase fw-600">Return Requested At</div>
                            <div class="mt-1"><?= formatDateTime($assignment['return_requested_at']) ?></div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($assignment['admin_notes']): ?>
                    <div class="mt-3 pt-3 border-top">
                        <div class="text-xs text-muted text-uppercase fw-600 mb-1">Admin Notes</div>
                        <div class="bg-light rounded p-2 small"><?= nl2br(htmlspecialchars($assignment['admin_notes'])) ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($assignment['supervisor_notes']): ?>
                    <div class="mt-3 pt-3 border-top">
                        <div class="text-xs text-muted text-uppercase fw-600 mb-1">Supervisor Notes</div>
                        <div class="bg-light rounded p-2 small"><?= nl2br(htmlspecialchars($assignment['supervisor_notes'])) ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <!-- Right: Supervisor Info + Timeline -->
    <div class="col-lg-5">

        <!-- Supervisor Card -->
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-person-badge me-2 text-primary"></i>Supervisor</div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-700"
                        style="width:48px;height:48px;font-size:1.2rem;flex-shrink:0">
                        <?= strtoupper(substr($assignment['supervisor_name'], 0, 1)) ?>
                    </div>
                    <div>
                        <div class="fw-600"><?= htmlspecialchars($assignment['supervisor_name']) ?></div>
                        <div class="text-muted small"><?= htmlspecialchars($assignment['supervisor_email']) ?></div>
                    </div>
                </div>
                <div class="row g-2 text-sm">
                    <div class="col-6">
                        <div class="text-xs text-muted text-uppercase fw-600">Employee ID</div>
                        <div class="mt-1"><?= htmlspecialchars($assignment['employee_id'] ?? '—') ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-xs text-muted text-uppercase fw-600">Phone</div>
                        <div class="mt-1"><?= htmlspecialchars($assignment['supervisor_phone'] ?? '—') ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-xs text-muted text-uppercase fw-600">Department</div>
                        <div class="mt-1"><?= htmlspecialchars($assignment['department'] ?? '—') ?></div>
                    </div>
                    <div class="col-6">
                        <div class="text-xs text-muted text-uppercase fw-600">Designation</div>
                        <div class="mt-1"><?= htmlspecialchars($assignment['designation'] ?? '—') ?></div>
                    </div>
                    <div class="col-12">
                        <div class="text-xs text-muted text-uppercase fw-600">Location</div>
                        <div class="mt-1"><?= htmlspecialchars($assignment['location'] ?? '—') ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="card">
            <div class="card-header"><i class="bi bi-clock-history me-2 text-primary"></i>Timeline</div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                    $steps = [
                        ['label' => 'Assigned',         'date' => $assignment['assigned_date'],       'done' => true,  'icon' => 'send', 'color' => 'primary'],
                        ['label' => 'Receipt Confirmed', 'date' => $assignment['confirmed_at'],        'done' => !empty($assignment['confirmed_at']),        'icon' => 'check-circle', 'color' => 'success'],
                        ['label' => 'Return Requested',  'date' => $assignment['return_requested_at'], 'done' => !empty($assignment['return_requested_at']), 'icon' => 'arrow-return-left', 'color' => 'info'],
                        ['label' => 'Returned',          'date' => $assignment['actual_return_date'],  'done' => !empty($assignment['actual_return_date']),  'icon' => 'box-arrow-in-down', 'color' => 'secondary'],
                    ];
                    foreach ($steps as $step):
                    ?>
                        <div class="d-flex gap-3 mb-3">
                            <div class="d-flex flex-column align-items-center">
                                <div class="rounded-circle d-flex align-items-center justify-content-center"
                                    style="width:32px;height:32px;flex-shrink:0;background:<?= $step['done'] ? 'var(--bs-' . $step['color'] . ')' : '#e9ecef' ?>;color:<?= $step['done'] ? '#fff' : '#adb5bd' ?>">
                                    <i class="bi bi-<?= $step['icon'] ?>" style="font-size:.75rem"></i>
                                </div>
                            </div>
                            <div class="pt-1">
                                <div class="fw-600 small <?= $step['done'] ? '' : 'text-muted' ?>"><?= $step['label'] ?></div>
                                <div class="text-xs text-muted"><?= $step['done'] ? formatDateTime($step['date']) : 'Pending' ?></div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Receive Device Modal -->
<div class="modal fade" id="modalReceiveDevice" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="bi bi-box-arrow-in-down me-2 text-success"></i>Confirm Device Return</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formReceiveDevice">
                <div class="modal-body">
                    <input type="hidden" id="receiveAssignmentId" value="<?= $assignment['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-600">Admin Notes (optional)</label>
                        <textarea id="receiveNotes" class="form-control" rows="3"
                            placeholder="Device condition on return, any remarks…"></textarea>
                    </div>
                    <div class="alert alert-info py-2 small">
                        <i class="bi bi-info-circle me-1"></i>
                        Confirming will mark this device as <strong>Available</strong> and close the assignment.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-1"></i>Confirm Return
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>