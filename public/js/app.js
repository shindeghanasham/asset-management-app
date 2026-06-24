/* ============================================================
   Stock Tally Services Asset Management — Main JS
   ============================================================ */

const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.content || '';

/* ============================================================
   LOADING ANIMATION SYSTEM
   ============================================================ */

const Loader = (() => {
  const bar = document.getElementById('page-progress');
  const overlay = document.getElementById('page-loader');
  const spinner = document.getElementById('ajax-spinner');
  let barTimer = null;
  let ajaxCount = 0;

  /* ── Progress Bar ──────────────────────────────────────── */
  function barStart() {
    if (!bar) return;
    bar.classList.remove('done');
    bar.style.opacity = '1';
    bar.style.width = '0%';
    // Fast to 30%, then slow crawl
    requestAnimationFrame(() => {
      bar.style.transition = 'width .25s ease';
      bar.style.width = '30%';
    });
    clearTimeout(barTimer);
    barTimer = setTimeout(() => {
      bar.style.transition = 'width 8s ease-out';
      bar.style.width = '85%';
    }, 280);
  }

  function barDone() {
    if (!bar) return;
    clearTimeout(barTimer);
    bar.style.transition = 'width .15s ease';
    bar.style.width = '100%';
    setTimeout(() => { bar.classList.add('done'); }, 200);
  }

  /* ── Overlay ───────────────────────────────────────────── */
  function show(text = 'Loading…') {
    if (!overlay) return;
    const txt = overlay.querySelector('.loader-text');
    if (txt) txt.textContent = text;
    overlay.classList.add('visible');
    barStart();
  }

  function hide() {
    if (!overlay) return;
    overlay.classList.remove('visible');
    barDone();
  }

  /* ── AJAX Spinner ──────────────────────────────────────── */
  function ajaxStart() {
    ajaxCount++;
    if (spinner) spinner.classList.add('active');
    barStart();
  }

  function ajaxDone() {
    ajaxCount = Math.max(0, ajaxCount - 1);
    if (ajaxCount === 0) {
      if (spinner) spinner.classList.remove('active');
      barDone();
    }
  }

  return { show, hide, barStart, barDone, ajaxStart, ajaxDone };
})();

/* ── Page-navigation loader ─────────────────────────────── */
// Show overlay on any internal anchor navigation
document.addEventListener('click', function (e) {
  const a = e.target.closest('a[href]');
  if (!a) return;

  const href = a.getAttribute('href') || '';

  // Skip: external, hash, blank target, download, AJAX-only buttons
  if (
    href.startsWith('http') ||
    href.startsWith('#') ||
    href === '' ||
    a.target === '_blank' ||
    a.hasAttribute('download') ||
    a.dataset.noLoader
  ) return;

  // Skip export links — they trigger file downloads, not page loads
  const isExport = href.includes('exportdevicescsv') ||
    href.includes('exportassignmentscsv') ||
    href.includes('exportpdf');
  if (isExport) return;

  Loader.show('Loading…');
});

// Also show on form submit
document.addEventListener('submit', function (e) {
  const form = e.target;
  if (form.dataset.noLoader) return;
  // Skip AJAX forms
  if (form.id === 'assignForm' ||
    form.id === 'formRequestReturn' ||
    form.id === 'formReceiveDevice' ||
    form.id === 'formReviewReport') return;
  Loader.show('Saving…');
});

// Hide overlay when page fully loads (handles browser back/forward)
window.addEventListener('pageshow', () => Loader.hide());
window.addEventListener('load', () => Loader.hide());

/* ── Sidebar nav: add shimmer on click ──────────────────── */
document.querySelectorAll('.nav-link-item').forEach(link => {
  link.addEventListener('click', function () {
    // Remove active shimmer from all
    document.querySelectorAll('.nav-link-item').forEach(l => {
      l.classList.remove('nav-link-loading');
    });
    this.classList.add('nav-link-loading');
  });
});

/* ── jQuery AJAX global hooks ───────────────────────────── */
$(document)
  .ajaxStart(() => Loader.ajaxStart())
  .ajaxStop(() => Loader.ajaxDone());

/* ── Button loading helper ──────────────────────────────── */
function setButtonLoading(btn, loading, text = '') {
  if (loading) {
    btn.dataset.originalHtml = btn.innerHTML;
    btn.innerHTML = `<span class="btn-text">${text || btn.textContent.trim()}</span>`;
    btn.classList.add('btn-loading');
    btn.disabled = true;
  } else {
    btn.innerHTML = btn.dataset.originalHtml || btn.innerHTML;
    btn.classList.remove('btn-loading');
    btn.disabled = false;
  }
}

/* ── Skeleton helpers ────────────────────────────────────── */
function skeletonStatCard() {
  return `
    <div class="skeleton-stat-card">
      <span class="skeleton skeleton-icon"></span>
      <div class="skeleton-body">
        <span class="skeleton skeleton-label"></span>
        <span class="skeleton skeleton-value"></span>
      </div>
    </div>`;
}

// Inject skeletons into stat row before real data loads
// (runs immediately, replaced by PHP-rendered cards)
(function injectSkeletons() {
  const row = document.querySelector('.stat-row');
  if (!row || row.dataset.loaded) return;
  // Mark as loaded so we don't double-inject
  row.dataset.loaded = '1';
})();



/* ── DataTables default init ────────────────────────────── */
$(function () {
  if ($.fn.DataTable) {
    $('.datatable').DataTable({
      responsive: true,
      pageLength: 15,
      language: {
        search: '<i class="bi bi-search"></i>',
        searchPlaceholder: 'Search…',
      },
      dom: "<'row mb-2'<'col-sm-6'l><'col-sm-6'f>>" +
        "<'row'<'col-12'tr>>" +
        "<'row mt-2'<'col-sm-5'i><'col-sm-7'p>>",
    });
  }
});

/* ── Sidebar toggle ─────────────────────────────────────── */
document.getElementById('sidebarToggle')?.addEventListener('click', () => {
  document.getElementById('sidebar').classList.toggle('open');
});

/* ── Toast helper ───────────────────────────────────────── */
function showToast(message, type = 'success') {
  const id = 'toast_' + Date.now();
  const icons = { success: 'check-circle-fill', danger: 'x-circle-fill', warning: 'exclamation-triangle-fill', info: 'info-circle-fill' };
  const html = `
    <div id="${id}" class="toast align-items-center text-bg-${type} border-0 show" role="alert">
      <div class="d-flex">
        <div class="toast-body">
          <i class="bi bi-${icons[type] || 'info-circle-fill'} me-2"></i>${message}
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
      </div>
    </div>`;
  const container = document.getElementById('toastContainer');
  if (container) {
    container.insertAdjacentHTML('beforeend', html);
    setTimeout(() => document.getElementById(id)?.remove(), 4000);
  }
}

/* ── AJAX Delete with confirmation ──────────────────────── */
$(document).on('click', '.btn-delete', function () {
  const url = $(this).data('url');
  const name = $(this).data('name') || 'this item';
  const btn = this;

  if (!confirm(`Are you sure you want to delete "${name}"? This action cannot be undone.`)) return;

  setButtonLoading(btn, true, 'Deleting…');

  $.ajax({
    url,
    method: 'POST',
    data: { csrf_token: CSRF_TOKEN, _method: 'DELETE' },
    success: (res) => {
      if (res.success) {
        $(btn).closest('tr').fadeOut(300, function () { $(this).remove(); });
        showToast(res.message, 'success');
      } else {
        setButtonLoading(btn, false);
        showToast(res.message || 'Could not delete.', 'danger');
      }
    },
    error: () => {
      setButtonLoading(btn, false);
      showToast('Request failed.', 'danger');
    },
  });
});

/* ── Confirm receipt (supervisor) ───────────────────────── */
$(document).on('click', '.btn-confirm-receipt', function () {
  const id = $(this).data('id');
  const btn = this;
  setButtonLoading(btn, true, 'Confirming…');

  $.ajax({
    url: `?page=assignments&action=confirm&id=${id}`,
    method: 'POST',
    data: { csrf_token: CSRF_TOKEN },
    success: (res) => {
      if (res.success) {
        showToast(res.message);
        setTimeout(() => location.reload(), 1000);
      } else {
        setButtonLoading(btn, false);
        showToast(res.message, 'danger');
      }
    },
    error: () => { setButtonLoading(btn, false); showToast('Request failed.', 'danger'); },
  });
});

/* ── Request return (supervisor) ────────────────────────── */
$(document).on('click', '.btn-request-return', function () {
  const id = $(this).data('id');
  $('#returnAssignmentId').val(id);
  new bootstrap.Modal('#modalRequestReturn').show();
});

$('#formRequestReturn').on('submit', function (e) {
  e.preventDefault();
  const id = $('#returnAssignmentId').val();
  const notes = $('#returnNotes').val();
  const btn = $(this).find('[type=submit]')[0];
  setButtonLoading(btn, true, 'Submitting…');

  $.ajax({
    url: `?page=assignments&action=requestreturn&id=${id}`,
    method: 'POST',
    data: { csrf_token: CSRF_TOKEN, notes },
    success: (res) => {
      setButtonLoading(btn, false);
      bootstrap.Modal.getInstance('#modalRequestReturn')?.hide();
      if (res.success) { showToast(res.message); setTimeout(() => location.reload(), 1000); }
      else showToast(res.message, 'danger');
    },
    error: () => { setButtonLoading(btn, false); showToast('Request failed.', 'danger'); },
  });
});

/* ── Receive returned device (admin) ────────────────────── */
$(document).on('click', '.btn-receive-device', function () {
  const id = $(this).data('id');
  $('#receiveAssignmentId').val(id);
  new bootstrap.Modal('#modalReceiveDevice').show();
});

$('#formReceiveDevice').on('submit', function (e) {
  e.preventDefault();
  const id = $('#receiveAssignmentId').val();
  const notes = $('#receiveNotes').val();
  const btn = $(this).find('[type=submit]')[0];
  setButtonLoading(btn, true, 'Confirming…');

  $.ajax({
    url: `?page=assignments&action=receive&id=${id}`,
    method: 'POST',
    data: { csrf_token: CSRF_TOKEN, admin_notes: notes },
    success: (res) => {
      setButtonLoading(btn, false);
      bootstrap.Modal.getInstance('#modalReceiveDevice')?.hide();
      if (res.success) { showToast(res.message); setTimeout(() => location.reload(), 1000); }
      else showToast(res.message, 'danger');
    },
    error: () => { setButtonLoading(btn, false); showToast('Request failed.', 'danger'); },
  });
});

/* ── Status update (admin device) ───────────────────────── */
$(document).on('change', '.select-device-status', function () {
  const id = $(this).data('id');
  const status = $(this).val();
  $.ajax({
    url: `?page=devices&action=status&id=${id}`,
    method: 'POST',
    data: { csrf_token: CSRF_TOKEN, status },
    success: (res) => {
      if (res.success) showToast('Status updated.', 'success');
      else { showToast(res.message, 'danger'); location.reload(); }
    },
  });
});

/* ── Report review (admin) ──────────────────────────────── */
$(document).on('click', '.btn-review-report', function () {
  const id = $(this).data('id');
  $('#reviewReportId').val(id);
  new bootstrap.Modal('#modalReviewReport').show();
});

$('#formReviewReport').on('submit', function (e) {
  e.preventDefault();
  const id = $('#reviewReportId').val();
  const status = $('#reviewStatus').val();
  const remarks = $('#reviewRemarks').val();
  const btn = $(this).find('[type=submit]')[0];
  setButtonLoading(btn, true, 'Saving…');

  $.ajax({
    url: `?page=reports&action=review&id=${id}`,
    method: 'POST',
    data: { csrf_token: CSRF_TOKEN, status, remarks },
    success: (res) => {
      setButtonLoading(btn, false);
      bootstrap.Modal.getInstance('#modalReviewReport')?.hide();
      if (res.success) { showToast(res.message); setTimeout(() => location.reload(), 1000); }
      else showToast(res.message, 'danger');
    },
    error: () => { setButtonLoading(btn, false); showToast('Request failed.', 'danger'); },
  });
});

/* ── Notification polling ───────────────────────────────── */
function loadNotifications() {
  $.get('?page=notifications&action=count', (res) => {
    const c = res.count || 0;
    const el = document.getElementById('notifCount');
    if (el) { el.textContent = c; el.style.display = c > 0 ? 'flex' : 'none'; }
  });
}

loadNotifications();
setInterval(loadNotifications, 30000);

document.getElementById('notifBtn')?.addEventListener('show.bs.dropdown', () => {
  $.get('?page=notifications', (html) => {
    $('#notifList').html(html || '<span class="text-muted px-3 small">No new notifications.</span>');
  });
});

/* ── QR Code Scanner ────────────────────────────────────── */
let qrScanner = null;

function startQRScanner(videoId = 'qrScannerVideo') {
  if (typeof ZXing === 'undefined') return;
  const hints = new Map();
  hints.set(ZXing.DecodeHintType.POSSIBLE_FORMATS, [ZXing.BarcodeFormat.QR_CODE]);
  qrScanner = new ZXing.BrowserQRCodeReader(hints);

  qrScanner.decodeFromVideoDevice(null, videoId, (result, err) => {
    if (result) {
      stopQRScanner();
      handleQRResult(result.getText());
    }
  });
}

function stopQRScanner() {
  if (qrScanner) { qrScanner.reset(); qrScanner = null; }
}

function handleQRResult(text) {
  try {
    const data = JSON.parse(text);
    if (data.asset_tag) {
      window.location.href = `?page=devices&action=show&id=${data.id}`;
    }
  } catch (e) {
    showToast('Invalid QR code.', 'warning');
  }
}

document.getElementById('btnOpenQR')?.addEventListener('click', () => {
  new bootstrap.Modal('#modalQRScanner').show();
});

document.getElementById('modalQRScanner')?.addEventListener('shown.bs.modal', () => startQRScanner());
document.getElementById('modalQRScanner')?.addEventListener('hidden.bs.modal', () => stopQRScanner());

/* ── Generate QR code ───────────────────────────────────── */
$(document).on('click', '.btn-gen-qr', function () {
  const id = $(this).data('id');
  const btn = this;
  setButtonLoading(btn, true, 'Generating…');

  $.ajax({
    url: `?page=devices&action=generateqr&id=${id}`,
    method: 'POST',
    data: { csrf_token: CSRF_TOKEN },
    success: (res) => {
      if (res.success) { showToast('QR code generated!'); setTimeout(() => location.reload(), 1000); }
      else { setButtonLoading(btn, false); showToast(res.message, 'danger'); }
    },
    error: () => { setButtonLoading(btn, false); showToast('Request failed.', 'danger'); },
  });
});

/* ── Auto-dismiss alerts ────────────────────────────────── */
setTimeout(() => {
  document.querySelectorAll('.alert.alert-dismissible').forEach(a => {
    bootstrap.Alert.getOrCreateInstance(a)?.close();
  });
}, 5000);