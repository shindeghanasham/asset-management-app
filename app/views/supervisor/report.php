<?php
/**
 * Supervisor — Report Damage / Lost Device
 */
?>

<div class="page-header">
  <div>
    <h2><i class="bi bi-flag me-2 text-danger"></i>Report Device Issue</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-0">
        <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="?page=assignments&action=mydevices">My Devices</a></li>
        <li class="breadcrumb-item active">Report Issue</li>
      </ol>
    </nav>
  </div>
  <a href="?page=assignments&action=mydevices" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i>Back
  </a>
</div>

<!-- Warning Banner -->
<div class="alert alert-danger d-flex gap-3 align-items-start mb-4">
  <i class="bi bi-exclamation-octagon-fill fs-4 flex-shrink-0 mt-1"></i>
  <div>
    <div class="fw-700 mb-1">Important — Read Before Reporting</div>
    <div class="small">
      Submitting this form will immediately flag the device and notify the admin.
      Ensure the information is accurate. False reports may lead to disciplinary action.
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Report Form -->
  <div class="col-lg-7">
    <div class="card">
      <div class="card-header"><i class="bi bi-clipboard-x me-2 text-danger"></i>Issue Report Form</div>
      <div class="card-body">
        <form method="POST" action="?page=assignments&action=storereport&id=<?= $assignment['id'] ?>"
              enctype="multipart/form-data">
          <?= $csrf_field ?>

          <div class="mb-4">
            <label class="form-label fw-600">Issue Type <span class="text-danger">*</span></label>
            <div class="row g-3">
              <div class="col-6">
                <label class="d-flex align-items-center gap-3 border rounded p-3 cursor-pointer report-type-card"
                       style="cursor:pointer" id="cardDamaged">
                  <input type="radio" name="report_type" value="damaged" class="form-check-input mt-0 report-type-radio" required>
                  <div>
                    <div class="fw-700 text-danger"><i class="bi bi-tools me-1"></i>Damaged</div>
                    <div class="text-xs text-muted">Device is physically damaged or not functioning</div>
                  </div>
                </label>
              </div>
              <div class="col-6">
                <label class="d-flex align-items-center gap-3 border rounded p-3 cursor-pointer report-type-card"
                       style="cursor:pointer" id="cardLost">
                  <input type="radio" name="report_type" value="lost" class="form-check-input mt-0 report-type-radio" required>
                  <div>
                    <div class="fw-700 text-dark"><i class="bi bi-x-circle me-1"></i>Lost</div>
                    <div class="text-xs text-muted">Device cannot be located or has been stolen</div>
                  </div>
                </label>
              </div>
            </div>
          </div>

          <div class="mb-4">
            <label class="form-label fw-600">Detailed Description <span class="text-danger">*</span></label>
            <textarea name="description" class="form-control" rows="5" required
                      placeholder="Describe exactly what happened. Include:&#10;— When the incident occurred&#10;— Where it happened&#10;— How the damage occurred / last known location&#10;— Any witnesses or relevant details"></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label fw-600">Supporting Evidence <span class="text-muted small">(optional)</span></label>
            <input type="file" name="evidence" class="form-control" accept="image/*,.pdf">
            <div class="form-text">Attach a photo of the damaged device or any supporting document. Max 5MB.</div>
          </div>

          <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="confirmReport" required>
            <label class="form-check-label small" for="confirmReport">
              I confirm that the information provided above is accurate and true to the best of my knowledge.
            </label>
          </div>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-danger px-4">
              <i class="bi bi-flag me-2"></i>Submit Report
            </button>
            <a href="?page=assignments&action=mydevices" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Device Info Panel -->
  <div class="col-lg-5">
    <div class="card mb-3">
      <div class="card-header"><i class="bi bi-laptop me-2 text-primary"></i>Device Being Reported</div>
      <div class="card-body">
        <div class="row g-3">
          <?php
          $fields = [
            ['Asset Tag',     $assignment['asset_tag']],
            ['Device Type',   $assignment['device_type']],
            ['Brand',         $assignment['brand']],
            ['Model',         $assignment['model']],
            ['Serial Number', $assignment['serial_number']],
            ['Assigned Date', formatDate($assignment['assigned_date'])],
          ];
          foreach ($fields as [$label, $val]):
          ?>
          <div class="col-6">
            <div class="text-xs text-muted text-uppercase fw-600"><?= $label ?></div>
            <div class="mt-1 fw-600 small"><?= htmlspecialchars($val) ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="card border-warning">
      <div class="card-header bg-warning bg-opacity-10 text-warning">
        <i class="bi bi-exclamation-triangle me-2"></i>What Happens Next?
      </div>
      <div class="card-body">
        <ol class="ps-3 small text-muted mb-0">
          <li class="mb-2">Your report is submitted and admin is notified immediately.</li>
          <li class="mb-2">Device status is updated to <strong>Damaged</strong> or <strong>Lost</strong>.</li>
          <li class="mb-2">Admin will review and contact you for further details.</li>
          <li>The case will be marked <strong>Resolved</strong> once the admin closes it.</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<style>
.report-type-card { transition: all .15s; }
.report-type-card:has(input:checked) { border-color: #dc3545 !important; background: #fff5f5; }
</style>

<script>
// Highlight selected report type card
document.querySelectorAll('.report-type-radio').forEach(radio => {
  radio.addEventListener('change', function () {
    document.querySelectorAll('.report-type-card').forEach(c => c.classList.remove('border-danger', 'bg-light'));
    if (this.checked) {
      this.closest('.report-type-card').classList.add('border-danger');
    }
  });
});
</script>