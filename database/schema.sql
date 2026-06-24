-- ============================================================
-- Stock Tally Services Asset Management System
-- Database Schema
-- Version: 1.0.0
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";

-- ============================================================
-- Database
-- ============================================================
CREATE DATABASE IF NOT EXISTS `asset_management`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `asset_management`;

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE `users` (
  `id`              INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`            VARCHAR(100) NOT NULL,
  `email`           VARCHAR(150) NOT NULL,
  `password`        VARCHAR(255) NOT NULL,
  `role`            ENUM('admin','supervisor') NOT NULL DEFAULT 'supervisor',
  `phone`           VARCHAR(20) DEFAULT NULL,
  `profile_image`   VARCHAR(255) DEFAULT NULL,
  `reset_token`     VARCHAR(64) DEFAULT NULL,
  `reset_expires`   DATETIME DEFAULT NULL,
  `is_active`       TINYINT(1) NOT NULL DEFAULT 1,
  `last_login`      DATETIME DEFAULT NULL,
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_email` (`email`),
  KEY `idx_role` (`role`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: supervisors (extended profile for supervisor role)
-- ============================================================
CREATE TABLE `supervisors` (
  `id`              INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`         INT(11) UNSIGNED NOT NULL,
  `employee_id`     VARCHAR(50) NOT NULL,
  `department`      VARCHAR(100) DEFAULT NULL,
  `designation`     VARCHAR(100) DEFAULT NULL,
  `location`        VARCHAR(150) DEFAULT NULL,
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_id` (`user_id`),
  UNIQUE KEY `uk_employee_id` (`employee_id`),
  CONSTRAINT `fk_supervisors_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: devices
-- ============================================================
CREATE TABLE `devices` (
  `id`              INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `device_type`     ENUM('Laptop','Zebra Scanner') NOT NULL,
  `brand`           VARCHAR(100) NOT NULL,
  `model`           VARCHAR(100) NOT NULL,
  `serial_number`   VARCHAR(100) NOT NULL,
  `asset_tag`       VARCHAR(100) NOT NULL,
  `purchase_date`   DATE DEFAULT NULL,
  `warranty_expiry` DATE DEFAULT NULL,
  `status`          ENUM('available','assigned','damaged','lost','maintenance') NOT NULL DEFAULT 'available',
  `condition_notes` TEXT DEFAULT NULL,
  `qr_code_path`    VARCHAR(255) DEFAULT NULL,
  `created_by`      INT(11) UNSIGNED NOT NULL,
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_serial_number` (`serial_number`),
  UNIQUE KEY `uk_asset_tag` (`asset_tag`),
  KEY `idx_device_type` (`device_type`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_devices_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: assignments
-- ============================================================
CREATE TABLE `assignments` (
  `id`                  INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `device_id`           INT(11) UNSIGNED NOT NULL,
  `supervisor_id`       INT(11) UNSIGNED NOT NULL,
  `assigned_by`         INT(11) UNSIGNED NOT NULL,
  `assigned_date`       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expected_return`     DATE DEFAULT NULL,
  `actual_return_date`  DATETIME DEFAULT NULL,
  `returned_to`         INT(11) UNSIGNED DEFAULT NULL,
  `status`              ENUM('pending','confirmed','return_requested','returned','damaged','lost') NOT NULL DEFAULT 'pending',
  `purpose`             TEXT DEFAULT NULL,
  `supervisor_notes`    TEXT DEFAULT NULL,
  `admin_notes`         TEXT DEFAULT NULL,
  `confirmed_at`        DATETIME DEFAULT NULL,
  `return_requested_at` DATETIME DEFAULT NULL,
  `created_at`          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_device_id` (`device_id`),
  KEY `idx_supervisor_id` (`supervisor_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_assignments_device` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `fk_assignments_supervisor` FOREIGN KEY (`supervisor_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_assignments_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_assignments_returned_to` FOREIGN KEY (`returned_to`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: reports (damage / lost reports)
-- ============================================================
CREATE TABLE `reports` (
  `id`              INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `assignment_id`   INT(11) UNSIGNED NOT NULL,
  `device_id`       INT(11) UNSIGNED NOT NULL,
  `reported_by`     INT(11) UNSIGNED NOT NULL,
  `report_type`     ENUM('damaged','lost') NOT NULL,
  `description`     TEXT NOT NULL,
  `evidence_path`   VARCHAR(255) DEFAULT NULL,
  `status`          ENUM('open','reviewed','resolved') NOT NULL DEFAULT 'open',
  `admin_remarks`   TEXT DEFAULT NULL,
  `reviewed_by`     INT(11) UNSIGNED DEFAULT NULL,
  `reviewed_at`     DATETIME DEFAULT NULL,
  `created_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at`      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_assignment_id` (`assignment_id`),
  KEY `idx_device_id` (`device_id`),
  KEY `idx_report_type` (`report_type`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_reports_assignment` FOREIGN KEY (`assignment_id`) REFERENCES `assignments` (`id`),
  CONSTRAINT `fk_reports_device` FOREIGN KEY (`device_id`) REFERENCES `devices` (`id`),
  CONSTRAINT `fk_reports_reported_by` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: activity_logs
-- ============================================================
CREATE TABLE `activity_logs` (
  `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11) UNSIGNED DEFAULT NULL,
  `action`      VARCHAR(100) NOT NULL,
  `module`      VARCHAR(50) NOT NULL,
  `description` TEXT NOT NULL,
  `ip_address`  VARCHAR(45) DEFAULT NULL,
  `user_agent`  VARCHAR(500) DEFAULT NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_module` (`module`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Table: notifications
-- ============================================================
CREATE TABLE `notifications` (
  `id`          INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`     INT(11) UNSIGNED NOT NULL,
  `title`       VARCHAR(200) NOT NULL,
  `message`     TEXT NOT NULL,
  `type`        ENUM('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `is_read`     TINYINT(1) NOT NULL DEFAULT 0,
  `link`        VARCHAR(255) DEFAULT NULL,
  `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_is_read` (`is_read`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Default Admin User
-- Password: Admin@123 (bcrypt hashed)
-- ============================================================
INSERT INTO `users` (`name`, `email`, `password`, `role`, `phone`, `is_active`) VALUES
('System Administrator', 'admin@stocktally.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '0000000000', 1);

-- Demo Supervisor
INSERT INTO `users` (`name`, `email`, `password`, `role`, `phone`, `is_active`) VALUES
('John Supervisor', 'supervisor@stocktally.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'supervisor', '9876543210', 1);

INSERT INTO `supervisors` (`user_id`, `employee_id`, `department`, `designation`, `location`) VALUES
(2, 'EMP-001', 'Warehouse', 'Floor Supervisor', 'Mumbai Hub');

-- Demo Devices
INSERT INTO `devices` (`device_type`, `brand`, `model`, `serial_number`, `asset_tag`, `purchase_date`, `warranty_expiry`, `status`, `created_by`) VALUES
('Laptop', 'Dell', 'Latitude 5520', 'DL-SN-001', 'STS-LAP-001', '2023-01-15', '2026-01-15', 'available', 1),
('Laptop', 'HP', 'EliteBook 840', 'HP-SN-002', 'STS-LAP-002', '2023-03-20', '2026-03-20', 'available', 1),
('Zebra Scanner', 'Zebra', 'TC52', 'ZB-SN-001', 'STS-ZEB-001', '2022-06-10', '2025-06-10', 'available', 1),
('Zebra Scanner', 'Zebra', 'MC3300', 'ZB-SN-002', 'STS-ZEB-002', '2022-08-15', '2025-08-15', 'available', 1),
('Zebra Scanner', 'Zebra', 'TC72', 'ZB-SN-003', 'STS-ZEB-003', '2023-05-01', '2026-05-01', 'available', 1);

COMMIT;