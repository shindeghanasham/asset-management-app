# Stock Tally Services — Asset Management System
## Installation Guide

---

### Requirements
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.4+
- Apache with `mod_rewrite` enabled
- XAMPP / WAMP / LAMP

---

### Step 1 — Copy Files

Place the entire `asset-management` folder inside your web root:

- **XAMPP (Windows):** `C:\xampp\htdocs\asset-management\`
- **LAMP (Linux):**    `/var/www/html/asset-management/`

---

### Step 2 — Create Database

1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **New** → Create database named `asset_management`
3. Select the database → click **Import**
4. Choose `database/schema.sql` → click **Go**

---

### Step 3 — Configure the App

Edit `config/config.php`:

```php
define('DB_HOST',  'localhost');
define('DB_NAME',  'asset_management');
define('DB_USER',  'root');       // your MySQL username
define('DB_PASS',  '');           // your MySQL password

define('APP_URL',  'http://localhost/asset-management/public');
```

---

### Step 4 — Folder Permissions

Ensure the uploads folder is writable:

**Linux/Mac:**
```bash
chmod -R 755 public/uploads/
chmod -R 755 logs/
```

**Windows XAMPP:** Right-click → Properties → Security → Allow Full Control

---

### Step 5 — Enable mod_rewrite (Apache)

In `httpd.conf` or your VirtualHost, ensure:
```apache
AllowOverride All
```

Then restart Apache.

---

### Step 6 — Access the App

Open your browser:
```
http://localhost/asset-management/public/
```

#### Default Login Credentials

| Role       | Email                        | Password   |
|------------|------------------------------|------------|
| Admin      | admin@stocktally.com         | password   |
| Supervisor | supervisor@stocktally.com    | password   |

> **Important:** Change these passwords immediately after first login!

---

### Folder Structure

```
asset-management/
├── config/            ← Database & app configuration
├── database/          ← SQL schema file
├── app/
│   ├── controllers/   ← MVC Controllers
│   ├── models/        ← Database models (PDO)
│   ├── views/         ← PHP HTML templates
│   └── helpers/       ← Database, Auth, Session, CSRF helpers
├── public/            ← Web root (point Apache/Nginx here)
│   ├── index.php      ← Front controller / entry point
│   ├── css/           ← Custom stylesheet
│   ├── js/            ← Custom JavaScript
│   └── uploads/
│       └── qrcodes/   ← Generated QR code images
└── logs/              ← Application error logs
```

---

### QR Code Generation

QR codes are generated using the free `api.qrserver.com` API.
The server running this application **requires internet access** to generate QR codes.

To generate offline, replace the API call in `DeviceController::generateQR()` with a local library like [phpqrcode](https://github.com/t0k4rt/phpqrcode).

---

### Security Notes

- All database queries use **PDO prepared statements** (SQL injection protected)
- All forms use **CSRF tokens**
- Passwords are hashed with **bcrypt** (cost 12)
- Sessions use **HttpOnly cookies**
- The `app/`, `config/`, `database/` directories are protected from web access via `.htaccess`

---

### Troubleshooting

| Problem | Solution |
|---------|----------|
| Blank page | Enable PHP error display: `APP_ENV = 'development'` |
| DB connection failed | Check credentials in `config/config.php` |
| QR not generating | Check internet access; verify `public/uploads/qrcodes/` is writable |
| 404 on all pages | Enable `mod_rewrite`; set `AllowOverride All` |
| Session errors | Ensure `session.save_path` is writable |

---

### Support

Built for **Stock Tally Services** — v1.0.0