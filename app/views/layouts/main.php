<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= CSRF::token() ?>">
    <title><?= htmlspecialchars($title ?? 'Dashboard') ?> — <?= APP_NAME ?></title>
    <link rel="icon" href="<?= APP_URL ?>/images/images.png" type="image/x-icon">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= APP_URL ?>/css/app.css" rel="stylesheet">
</head>

<body>

    <!-- ── Top Progress Bar ─────────────────────────────────── -->
    <div id="page-progress"></div>

    <!-- ── Full-page Loader Overlay ─────────────────────────── -->
    <div id="page-loader">
        <div class="loader-ring"></div>
        <div class="loader-text">Loading…</div>
    </div>

    <!-- ── AJAX corner spinner ──────────────────────────────── -->
    <div id="ajax-spinner"></div>

    <!-- ── Sidebar ──────────────────────────────────────────── -->
    <nav id="sidebar" class="sidebar">
        <div class="sidebar-brand">
            <!-- <i class="bi bi-boxes me-2"></i> -->
            <img src="<?= APP_URL ?>/images/images.png" alt="Logo" width="30" height="30" class="me-2">
            <span>Stock Tally<br><small>Asset Management</small></span>
        </div>

        <ul class="sidebar-nav">
            <li class="nav-label">Main</li>

            <li class="<?= ($_GET['page'] ?? '') === 'dashboard' ? 'active' : '' ?>">
                <a href="?page=dashboard" class="nav-link-item"><i class="bi bi-speedometer2"></i> Dashboard</a>
            </li>

            <?php if (Auth::isAdmin()): ?>
                <li class="nav-label">Management</li>

                <li class="<?= ($_GET['page'] ?? '') === 'devices' ? 'active' : '' ?>">
                    <a href="?page=devices" class="nav-link-item"><i class="bi bi-laptop"></i> Devices</a>
                </li>

                <li class="<?= ($_GET['page'] ?? '') === 'supervisors' ? 'active' : '' ?>">
                    <a href="?page=supervisors" class="nav-link-item"><i class="bi bi-people"></i> Supervisors</a>
                </li>

                <li class="<?= ($_GET['page'] ?? '') === 'assignments' ? 'active' : '' ?>">
                    <a href="?page=assignments" class="nav-link-item"><i class="bi bi-arrow-left-right"></i> Assignments</a>
                </li>

                <li class="nav-label">Reports</li>

                <li class="<?= ($_GET['page'] ?? '') === 'reports' && empty($_GET['action']) ? 'active' : '' ?>">
                    <a href="?page=reports">
                        <i class="bi bi-exclamation-triangle"></i> Damage / Lost
                    </a>
                </li>

                <li class="<?= ($_GET['page'] ?? '') === 'reports' && ($_GET['action'] ?? '') === 'devices' ? 'active' : '' ?>">
                    <a href="?page=reports&action=devices">
                        <i class="bi bi-file-earmark-bar-graph"></i> Device Report
                    </a>
                </li>

                <li class="<?= ($_GET['page'] ?? '') === 'reports' && ($_GET['action'] ?? '') === 'assignments' ? 'active' : '' ?>">
                    <a href="?page=reports&action=assignments">
                        <i class="bi bi-file-earmark-text"></i> Assignment Report
                    </a>
                </li>

            <?php else: ?>
                <li class="nav-label">My Assets</li>

                <li class="<?= ($_GET['action'] ?? '') === 'mydevices' ? 'active' : '' ?>">
                    <a href="?page=assignments&action=mydevices" class="nav-link-item"><i class="bi bi-phone"></i> My Devices</a>
                </li>
            <?php endif; ?>

            <li class="nav-label">Account</li>
            <li class="<?= ($_GET['page'] ?? '') === 'profile' ? 'active' : '' ?>">
                <a href="?page=profile" class="nav-link-item"><i class="bi bi-person-circle"></i> Profile</a>
            </li>
        </ul>

        <div class="sidebar-footer">
            <small style="color: var(--text-light);">v<?= APP_VERSION ?></small>
        </div>
    </nav>

    <!-- ── Main Content ──────────────────────────────────────── -->
    <div id="main-content">

        <!-- Top Navbar -->
        <header class="topbar">
            <button id="sidebarToggle" class="btn btn-sm btn-outline-secondary">
                <i class="bi bi-list"></i>
            </button>

            <div class="topbar-title d-none d-md-block">
                <?= htmlspecialchars($title ?? 'Dashboard') ?>
            </div>

            <div class="topbar-actions ms-auto d-flex align-items-center gap-3">
                <!-- Notifications Bell -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary position-relative" id="notifBtn" data-bs-toggle="dropdown">
                        <i class="bi bi-bell"></i>
                        <span class="badge-notif" id="notifCount" style="display:none;">0</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end notif-dropdown p-2">
                        <h6 class="dropdown-header">Notifications</h6>
                        <div id="notifList"><span class="text-muted px-3">Loading…</span></div>
                        <div class="dropdown-divider"></div>
                        <a href="?page=notifications" class="dropdown-item text-center small">View all</a>
                    </div>
                </div>

                <!-- User menu -->
                <div class="dropdown">
                    <button class="btn btn-sm btn-primary dropdown-toggle" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle me-1"></i>
                        <?= htmlspecialchars(Auth::name() ?? '') ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted"><?= ucfirst(Auth::role()) ?></span></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="?page=profile"><i class="bi bi-person me-2"></i>Profile</a></li>
                        <li><a class="dropdown-item text-danger" href="?page=auth&action=logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="page-content">

            <!-- Flash messages -->
            <?php if (!empty($flash_success)): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flash_success) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($flash_error)): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i><?= htmlspecialchars($flash_error) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (!empty($flash_info)): ?>
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="bi bi-info-circle me-2"></i><?= htmlspecialchars($flash_info) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Actual view content injected here -->
            <?php require $contentFile; ?>

        </main>
    </div>

    <!-- Toast container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <!-- QR Scanner (zxing) -->
    <script src="https://unpkg.com/@zxing/library@latest/umd/index.min.js"></script>
    <script src="<?= APP_URL ?>/js/app.js"></script>
</body>

</html>