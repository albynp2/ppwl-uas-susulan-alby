-- MySQL schema + dummy data for admin-wedding-book

CREATE DATABASE IF NOT EXISTS admin_wedding_book CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE admin_wedding_book;

CREATE TABLE IF NOT EXISTS users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS mua_packages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(255) NOT NULL UNIQUE,
    name VARCHAR(255) NOT NULL,
    facilities TEXT NOT NULL,
    duration_hours INT UNSIGNED NOT NULL,
    price DECIMAL(14,2) NOT NULL,
    status ENUM('active','promo','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE IF NOT EXISTS bookings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    booking_code VARCHAR(255) NOT NULL UNIQUE,
    client_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    package_id BIGINT UNSIGNED NULL,
    event_date DATE NOT NULL,
    notes TEXT NULL,
    status ENUM('new','confirmed','follow_up','cancelled') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT fk_bookings_package FOREIGN KEY (package_id) REFERENCES mua_packages(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS mua_schedules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    schedule_date DATE NOT NULL,
    schedule_time TIME NOT NULL,
    mua_name VARCHAR(255) NOT NULL,
    location VARCHAR(255) NOT NULL,
    booking_code VARCHAR(255) NULL,
    status ENUM('scheduled','pending','completed','cancelled') NOT NULL DEFAULT 'scheduled',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Dummy admin login
-- email: admin@wedding.com
-- password: admin123
INSERT INTO users (name, email, password, created_at, updated_at)
VALUES ('Admin Wedding', 'admin@wedding.com', '$2y$12$O1G1ZK1SCd9C0rlizIFT8.jjGJiZyEvEQy53m6T7RJ.IV.OZI.YMK', NOW(), NOW())
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    password = VALUES(password),
    updated_at = NOW();

INSERT INTO mua_packages (code, name, facilities, duration_hours, price, status, created_at, updated_at)
VALUES
('PKT-001', 'Silver', 'Makeup + Hairdo', 3, 2500000, 'active', NOW(), NOW()),
('PKT-002', 'Gold', 'Makeup + Hairdo + Retouch', 5, 4000000, 'active', NOW(), NOW()),
('PKT-003', 'Platinum', 'Full Day Makeup + 2 Look', 8, 6500000, 'promo', NOW(), NOW())
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    facilities = VALUES(facilities),
    duration_hours = VALUES(duration_hours),
    price = VALUES(price),
    status = VALUES(status),
    updated_at = NOW();

INSERT INTO bookings (booking_code, client_name, email, phone, package_id, event_date, notes, status, created_at, updated_at)
VALUES
('BK-20260305-01', 'Andi & Sari', 'andi.sari@mail.com', '081234567890', 2, '2026-03-05', 'Request makeup natural', 'confirmed', NOW(), NOW()),
('BK-20260309-02', 'Bima & Rina', 'bima.rina@mail.com', '081234560001', 1, '2026-03-09', NULL, 'new', NOW(), NOW()),
('BK-20260315-03', 'Nanda & Putri', 'nanda.putri@mail.com', '081234560002', 3, '2026-03-15', 'Need early makeup', 'follow_up', NOW(), NOW())
ON DUPLICATE KEY UPDATE
    client_name = VALUES(client_name),
    email = VALUES(email),
    phone = VALUES(phone),
    package_id = VALUES(package_id),
    event_date = VALUES(event_date),
    notes = VALUES(notes),
    status = VALUES(status),
    updated_at = NOW();

INSERT INTO mua_schedules (schedule_date, schedule_time, mua_name, location, booking_code, status, created_at, updated_at)
VALUES
('2026-03-05', '08:00:00', 'Sarah MUA', 'Hotel A', 'BK-20260305-01', 'scheduled', NOW(), NOW()),
('2026-03-09', '09:30:00', 'Nina MUA', 'Gedung B', 'BK-20260309-02', 'scheduled', NOW(), NOW()),
('2026-03-15', '07:30:00', 'Rika MUA', 'Ballroom C', 'BK-20260315-03', 'pending', NOW(), NOW());
