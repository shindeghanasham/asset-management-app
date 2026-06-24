<?php
/**
 * Application Configuration
 * Edit these values to match your environment.
 */

// ── Database ─────────────────────────────────────────────────
define('DB_HOST',     'localhost');
define('DB_PORT',     '4306');
define('DB_NAME',     'asset_management');
define('DB_USER',     'root');
define('DB_PASS',     '');
define('DB_CHARSET',  'utf8mb4');

// ── Application ──────────────────────────────────────────────
define('APP_NAME',    'Stock Tally Services Asset Management');
define('APP_VERSION', '1.0.0');
define('APP_URL',     'http://localhost/stocktallyservices/public');
// define('APP_URL',     'http://192.168.1.11/stocktallyservices/public');
define('APP_ENV',     'production'); // 'development' | 'production'

// ── Security ─────────────────────────────────────────────────
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_LIFETIME', 3600); // 1 hour
define('BCRYPT_COST', 12);

// ── File Uploads ─────────────────────────────────────────────
define('UPLOAD_PATH',     ROOT_PATH . '/public/uploads');
define('QR_CODE_PATH',    ROOT_PATH . '/public/uploads/qrcodes');
define('MAX_FILE_SIZE',   5 * 1024 * 1024); // 5 MB
define('ALLOWED_TYPES',   ['image/jpeg', 'image/png', 'image/gif']);

// ── Pagination ───────────────────────────────────────────────
define('RECORDS_PER_PAGE', 15);

// ── Email (optional – for forgot password) ───────────────────
define('MAIL_HOST',     'smtp.mailtrap.io');
define('MAIL_PORT',     587);
define('MAIL_USERNAME', '');
define('MAIL_PASSWORD', '');
define('MAIL_FROM',     'noreply@stocktally.com');
define('MAIL_FROM_NAME', APP_NAME);