-- Schema for rolex_ng_mahirap (from the repo's `databaseSetting` file,
-- with its broken comment lines fixed and the ALTER TABLEs folded in).
-- Runs automatically on first `docker compose up` with an empty db volume.
-- Safe to re-import manually (e.g. in phpMyAdmin under XAMPP).

CREATE DATABASE IF NOT EXISTS rolex_ng_mahirap;
USE rolex_ng_mahirap;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_verified TINYINT(1) DEFAULT 0,
    verification_token VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(64) DEFAULT NULL,
    reset_expires DATETIME DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Dev-only default admin (admin/adminpass). Plaintext works because
-- admin/index.php accepts it once and rehashes it on first login.
INSERT INTO admins (username, password)
SELECT 'admin', 'adminpass'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE username = 'admin');
