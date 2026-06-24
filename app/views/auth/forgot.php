<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password — <?= APP_NAME ?></title>
    <link rel="icon" href="<?= APP_URL ?>/images/images.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/css/app.css" rel="stylesheet">
</head>

<body class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <i class="bi bi-key"></i>
            <h1>Forgot Password</h1>
            <small>Enter your email to receive a reset link</small>
        </div>

        <?php if (!empty($message)): ?>
            <div class="alert alert-success"><i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($message) ?></div>
            <?php if (!empty($debug_link)): ?>
                <div class="alert alert-warning small"><strong>Dev mode reset link:</strong><br>
                    <a href="<?= htmlspecialchars($debug_link) ?>"><?= htmlspecialchars($debug_link) ?></a>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="?page=auth&action=forgot">
            <?= $csrf_field ?>
            <div class="mb-3">
                <label class="form-label fw-600">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control" placeholder="you@example.com" required autofocus>
                </div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Send Reset Link</button>
            <a href="?page=auth&action=login" class="btn btn-link w-100 mt-2 text-muted">Back to Login</a>
        </form>
    </div>
</body>

</html>