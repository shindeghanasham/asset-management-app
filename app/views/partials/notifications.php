<?php

/**
 * Notifications View — Full Page
 */
?>

<div class="page-header">
    <div>
        <h2><i class="bi bi-bell me-2 text-primary"></i>Notifications</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="?page=dashboard">Dashboard</a></li>
                <li class="breadcrumb-item active">Notifications</li>
            </ol>
        </nav>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-bell me-2"></i>All Notifications</span>
        <span class="badge bg-secondary"><?= count($notifications) ?></span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($notifications)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-bell-slash" style="font-size:3rem;opacity:.25"></i>
                <div class="mt-2 fw-600">No notifications yet</div>
                <div class="small">You're all caught up!</div>
            </div>
        <?php else: ?>
            <div class="list-group list-group-flush">
                <?php foreach ($notifications as $n): ?>
                    <?php
                    $icons = ['info' => 'info-circle', 'success' => 'check-circle', 'warning' => 'exclamation-triangle', 'danger' => 'x-circle'];
                    $icon  = $icons[$n['type']] ?? 'bell';
                    ?>
                    <div class="list-group-item list-group-item-action py-3 px-4 <?= $n['is_read'] ? '' : 'list-group-item-' . $n['type'] ?>">
                        <div class="d-flex gap-3">
                            <div class="flex-shrink-0">
                                <i class="bi bi-<?= $icon ?> text-<?= $n['type'] ?>" style="font-size:1.3rem"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="fw-600"><?= htmlspecialchars($n['title']) ?></div>
                                    <small class="text-muted ms-3 flex-shrink-0"><?= formatDateTime($n['created_at']) ?></small>
                                </div>
                                <div class="text-muted small mt-1"><?= htmlspecialchars($n['message']) ?></div>
                                <?php if ($n['link']): ?>
                                    <a href="<?= htmlspecialchars($n['link']) ?>" class="btn btn-sm btn-outline-<?= $n['type'] ?> mt-2">
                                        View Details <i class="bi bi-arrow-right ms-1"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                            <?php if (!$n['is_read']): ?>
                                <div class="flex-shrink-0">
                                    <span class="badge bg-<?= $n['type'] ?>" style="width:8px;height:8px;padding:0;border-radius:50%;display:block"></span>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>