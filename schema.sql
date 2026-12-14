CREATE DATABASE IF NOT EXISTS smart_campus_parking
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE smart_campus_parking;

-- 1. Users (Student, Staff, Guest, Admin)
CREATE TABLE users (
    user_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NULL UNIQUE,
    phone VARCHAR(30) NULL,
    role ENUM('student', 'staff', 'guest', 'admin') NOT NULL,
    ic_last4 CHAR(4) NULL,
    password_hash VARCHAR(255) NULL,
    department_or_faculty VARCHAR(120) NULL,
    status ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT chk_guest_ic_last4 CHECK (
        role <> 'guest' OR (ic_last4 IS NOT NULL AND ic_last4 REGEXP '^[0-9]{4}$')
    )
) ENGINE=InnoDB;

-- 2. Admin Access Keys (Hashed, Usage & Expiry Controlled)
CREATE TABLE admin_access_keys (
    key_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    key_label VARCHAR(80) NOT NULL,
    key_hash VARCHAR(255) NOT NULL,
    purpose ENUM('signup', 'login', 'both') NOT NULL DEFAULT 'both',
    expires_at DATETIME NOT NULL,
    max_uses INT UNSIGNED NOT NULL DEFAULT 50,
    used_count INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. Parking Zones (Temporal Validity + Role & Time Limits)
CREATE TABLE parking_zones (
    zone_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    zone_code VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    allowed_role ENUM('student', 'staff', 'guest', 'admin') NOT NULL,
    max_duration_minutes INT UNSIGNED NOT NULL DEFAULT 240,
    grace_minutes INT UNSIGNED NOT NULL DEFAULT 15,
    map_bounds_or_coords VARCHAR(120) NULL,
    valid_from DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    valid_to DATETIME NULL
) ENGINE=InnoDB;

-- 4. Numbered Parking Lots (L01-L50+)
CREATE TABLE parking_lots (
    lot_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    zone_id INT UNSIGNED NOT NULL,
    lot_number VARCHAR(20) NOT NULL,
    lot_type ENUM('standard', 'reserved', 'guest_short', 'admin_bay') NOT NULL DEFAULT 'standard',
    map_x DECIMAL(5,2) NOT NULL DEFAULT 50.00,
    map_y DECIMAL(5,2) NOT NULL DEFAULT 50.00,
    current_state ENUM('AVAILABLE', 'OCCUPIED', 'PENDING_CLEAR', 'OUT_OF_SERVICE') NOT NULL DEFAULT 'AVAILABLE',
    cctv_verified_empty TINYINT(1) NOT NULL DEFAULT 1,
    last_status_updated_by INT UNSIGNED NULL,
    last_status_updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_zone_lot_number (zone_id, lot_number),
    CONSTRAINT fk_lot_zone FOREIGN KEY (zone_id) REFERENCES parking_zones(zone_id),
    CONSTRAINT fk_lot_updater FOREIGN KEY (last_status_updated_by) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 5. Parking Sessions (Tracks Extension Cap & Pre-Expiry Window)
CREATE TABLE parking_sessions (
    session_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    lot_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    check_in_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL,
    check_out_at DATETIME NULL,
    extension_minutes_used INT UNSIGNED NOT NULL DEFAULT 0,
    extension_count INT UNSIGNED NOT NULL DEFAULT 0,
    status ENUM('ACTIVE', 'COMPLETED', 'OVERSTAYED', 'CANCELLED') NOT NULL DEFAULT 'ACTIVE',
    active_lock_lot_id INT UNSIGNED GENERATED ALWAYS AS (
        CASE WHEN status IN ('ACTIVE', 'OVERSTAYED') AND check_out_at IS NULL THEN lot_id ELSE NULL END
    ) STORED,
    active_lock_user_id INT UNSIGNED GENERATED ALWAYS AS (
        CASE WHEN status IN ('ACTIVE', 'OVERSTAYED') AND check_out_at IS NULL THEN user_id ELSE NULL END
    ) STORED,
    UNIQUE KEY uq_one_active_session_per_lot (active_lock_lot_id),
    UNIQUE KEY uq_one_active_session_per_user (active_lock_user_id),
    INDEX idx_lot_checkout (lot_id, check_out_at),
    INDEX idx_expires_status (expires_at, status),
    INDEX idx_user_checkin (user_id, check_in_at),
    CONSTRAINT fk_session_lot FOREIGN KEY (lot_id) REFERENCES parking_lots(lot_id),
    CONSTRAINT fk_session_user FOREIGN KEY (user_id) REFERENCES users(user_id)
) ENGINE=InnoDB;

-- 6. Compound Rates (Effective-Dated)
CREATE TABLE compound_rates (
    rate_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    applies_to_role ENUM('student', 'staff', 'guest', 'admin') NOT NULL,
    base_fee DECIMAL(10,2) NOT NULL DEFAULT 10.00,
    step_minutes INT UNSIGNED NOT NULL DEFAULT 60,
    step_fee DECIMAL(10,2) NOT NULL DEFAULT 5.00,
    grace_minutes INT UNSIGNED NOT NULL DEFAULT 15,
    effective_from DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    effective_to DATETIME NULL
) ENGINE=InnoDB;

-- 7. Compounds & Payments
CREATE TABLE compounds (
    compound_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id INT UNSIGNED NOT NULL UNIQUE,
    overstay_minutes INT UNSIGNED NOT NULL,
    amount_due DECIMAL(10,2) NOT NULL,
    status ENUM('UNPAID', 'PAID', 'WAIVED') NOT NULL DEFAULT 'UNPAID',
    payment_ref VARCHAR(100) NULL,
    paid_at DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_compound_session FOREIGN KEY (session_id) REFERENCES parking_sessions(session_id)
) ENGINE=InnoDB;

-- 8. Reminder Notifications
CREATE TABLE reminder_notifications (
    reminder_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id INT UNSIGNED NOT NULL,
    trigger_type ENUM('PRE_EXPIRY', 'EXPIRED', 'OVERSTAY_CCTV') NOT NULL,
    scheduled_for DATETIME NOT NULL,
    sent_at DATETIME NULL,
    delivery_status ENUM('PENDING', 'SENT', 'FAILED') NOT NULL DEFAULT 'PENDING',
    CONSTRAINT fk_reminder_session FOREIGN KEY (session_id) REFERENCES parking_sessions(session_id)
) ENGINE=InnoDB;

-- 9. Append-Only Audit Logs (CCTV, Lot Status, Auth, Compounds)
CREATE TABLE audit_logs (
    log_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    actor_user_id INT UNSIGNED NULL,
    event_type VARCHAR(60) NOT NULL,
    target_table VARCHAR(60) NOT NULL,
    target_id VARCHAR(60) NOT NULL,
    old_value VARCHAR(120) NULL,
    new_value VARCHAR(120) NULL,
    source ENUM('WEB_UI', 'CCTV_PANEL', 'SCHEDULER', 'AUTH') NOT NULL DEFAULT 'WEB_UI',
    reason VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Prevent UPDATE/DELETE on audit_logs for append-only integrity
DELIMITER //
CREATE TRIGGER trg_audit_no_update
BEFORE UPDATE ON audit_logs
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'audit_logs is append-only and cannot be updated.';
END//

CREATE TRIGGER trg_audit_no_delete
BEFORE DELETE ON audit_logs
FOR EACH ROW
BEGIN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'audit_logs is append-only and cannot be deleted.';
END//
DELIMITER ;

-- View 1: Live Zone Occupancy
CREATE OR REPLACE VIEW v_live_zone_occupancy AS
SELECT
    z.zone_id,
    z.zone_code,
    z.name AS zone_name,
    z.allowed_role,
    z.max_duration_minutes,
    z.grace_minutes,
    COUNT(l.lot_id) AS total_lots,
    SUM(CASE WHEN l.current_state = 'AVAILABLE' AND l.cctv_verified_empty = 1 THEN 1 ELSE 0 END) AS available_lots,
    SUM(CASE WHEN l.current_state = 'OCCUPIED' THEN 1 ELSE 0 END) AS occupied_lots,
    SUM(CASE WHEN l.current_state = 'PENDING_CLEAR' THEN 1 ELSE 0 END) AS pending_clear_lots,
    SUM(CASE WHEN l.current_state = 'OUT_OF_SERVICE' THEN 1 ELSE 0 END) AS out_of_service_lots
FROM parking_zones z
LEFT JOIN parking_lots l ON l.zone_id = z.zone_id
GROUP BY z.zone_id, z.zone_code, z.name, z.allowed_role, z.max_duration_minutes, z.grace_minutes;

-- View 2: Weekly Peak-Day Parking Statistics (Monday - Sunday)
CREATE OR REPLACE VIEW v_weekly_parking_day_stats AS
SELECT
    DAYOFWEEK(check_in_at) AS mysql_day_num,
    CASE DAYOFWEEK(check_in_at)
        WHEN 2 THEN 'Monday'
        WHEN 3 THEN 'Tuesday'
        WHEN 4 THEN 'Wednesday'
        WHEN 5 THEN 'Thursday'
        WHEN 6 THEN 'Friday'
        WHEN 7 THEN 'Saturday'
        WHEN 1 THEN 'Sunday'
    END AS day_name,
    CASE DAYOFWEEK(check_in_at)
        WHEN 2 THEN 1
        WHEN 3 THEN 2
        WHEN 4 THEN 3
        WHEN 5 THEN 4
        WHEN 6 THEN 5
        WHEN 7 THEN 6
        WHEN 1 THEN 7
    END AS sort_order,
    COUNT(*) AS total_sessions
FROM parking_sessions
GROUP BY mysql_day_num, day_name, sort_order
ORDER BY sort_order;

-- Seed Zones
INSERT INTO parking_zones (zone_code, name, allowed_role, max_duration_minutes, grace_minutes, map_bounds_or_coords) VALUES
('ZA', 'Zone A - Student Open Lot', 'student', 240, 15, 'North Campus Gate 1'),
('ZB', 'Zone B - Staff & Reserved', 'staff', 480, 20, 'Administration Block'),
('ZC', 'Zone C - Visitor & Guest Lot', 'guest', 120, 10, 'Main Entrance Drop-Off'),
('ZD', 'Zone D - Security & Admin Bay', 'admin', 720, 30, 'CCTV Control Wing');

-- Seed Numbered Lots L01 - L50 across zones
INSERT INTO parking_lots (zone_id, lot_number, lot_type, map_x, map_y, current_state, cctv_verified_empty)
SELECT
    CASE
        WHEN n <= 25 THEN 1
        WHEN n <= 38 THEN 2
        WHEN n <= 46 THEN 3
        ELSE 4
    END AS zone_id,
    CONCAT('L', LPAD(n, 2, '0')) AS lot_number,
    CASE
        WHEN n <= 25 THEN 'standard'
        WHEN n <= 38 THEN 'reserved'
        WHEN n <= 46 THEN 'guest_short'
        ELSE 'admin_bay'
    END AS lot_type,
    ((n - 1) % 10) * 10 + 5 AS map_x,
    FLOOR((n - 1) / 10) * 18 + 12 AS map_y,
    'AVAILABLE',
    1
FROM (
    SELECT a.N + b.N * 10 + 1 AS n
    FROM (SELECT 0 AS N UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9) a
    CROSS JOIN (SELECT 0 AS N UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4) b
    WHERE a.N + b.N * 10 + 1 <= 50
) nums;

-- Seed Compound Rates per Role
INSERT INTO compound_rates (applies_to_role, base_fee, step_minutes, step_fee, grace_minutes) VALUES
('student', 10.00, 60, 5.00, 15),
('staff', 15.00, 60, 8.00, 20),
('guest', 15.00, 30, 5.00, 10),
('admin', 0.00, 60, 0.00, 30);

-- Seed Default Admin User & Key Code ("CAMPUS-ADMIN-2026")
INSERT INTO users (full_name, email, phone, role, password_hash, department_or_faculty) VALUES
('Campus Parking Admin', 'admin@campus.edu.my', '012-3456789', 'admin',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Facilities & Security');
-- Note: Default password for seeded admin above is "password" — change immediately in production.

INSERT INTO admin_access_keys (key_label, key_hash, purpose, expires_at, max_uses, used_count, is_active) VALUES
('Primary Admin Key 2026', '$2y$10$E.nU.8iP9w1X7vR2kL4mOe6F3gH8jK1lM5nO7pQ9rS2tU4vW6xY8z.', 'both', '2027-12-31 23:59:59', 100, 0, 1);