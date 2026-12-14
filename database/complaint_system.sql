-- ============================================================
--  Campus Complaint and Maintenance Management System
--  Database file for MySQL (XAMPP / phpMyAdmin)
--
--  HOW TO IMPORT:
--    1. Start Apache and MySQL in the XAMPP Control Panel.
--    2. Open http://localhost/phpmyadmin
--    3. Click "Import", choose this file, and click "Go".
--
--  This file creates the database "complaint_system"
--  with 3 tables: users, categories, complaints.
-- ============================================================


-- ------------------------------------------------------------
-- 1. Create the database (and remove the old one if it exists)
-- ------------------------------------------------------------
DROP DATABASE IF EXISTS complaint_system;

CREATE DATABASE complaint_system
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE complaint_system;


-- ------------------------------------------------------------
-- 2. Table: users
--    Stores both students and the admin.
--    role = 'student' or 'admin'  (only 2 user roles)
-- ------------------------------------------------------------
CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    full_name   VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- ------------------------------------------------------------
-- 3. Table: categories
--    Types of university facilities a complaint can be about.
-- ------------------------------------------------------------
CREATE TABLE categories (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(50) NOT NULL UNIQUE
);


-- ------------------------------------------------------------
-- 4. Table: complaints
--    Each complaint belongs to one student (user_id)
--    and one category (category_id).
-- ------------------------------------------------------------
CREATE TABLE complaints (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    category_id  INT NOT NULL,
    title        VARCHAR(150) NOT NULL,
    location     VARCHAR(100) NOT NULL,
    description  TEXT NOT NULL,
    status       ENUM('Pending', 'In Progress', 'Resolved') NOT NULL DEFAULT 'Pending',
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id)     REFERENCES users(id)      ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);


-- ------------------------------------------------------------
-- 5. Sample data
-- ------------------------------------------------------------

-- Default accounts (passwords are stored as secure hashes)
--   Admin   -> email: admin@campus.edu    password: admin123
--   Student -> email: student@campus.edu  password: student123
INSERT INTO users (full_name, email, password, role) VALUES
('System Admin', 'admin@campus.edu',   '$2y$10$dcL5kkX.RFV4E7m3Kv6Zae.p8GzzscjWEEZPOw4tvXYmAb3BqacSW', 'admin'),
('Ali Ahmed',    'student@campus.edu', '$2y$10$tz3ysT.D3hkwDDvESib05edR.F7MrdjLfjEWDc5Fo3Vu310o6GZ5S', 'student');

-- Facility categories
INSERT INTO categories (name) VALUES
('Classroom'),
('Laboratory'),
('Furniture'),
('Electricity'),
('Internet');

-- A few example complaints so the admin pages are not empty
INSERT INTO complaints (user_id, category_id, title, location, description, status) VALUES
(2, 5, 'Wi-Fi not working',       'Library, 1st floor', 'The Wi-Fi has been disconnected since Monday morning.',   'Pending'),
(2, 4, 'Fan is not working',      'Room C-12',          'The ceiling fan in the middle row does not turn on.',      'In Progress'),
(2, 3, 'Broken chair',            'Room A-05',          'Two chairs in the last row have broken legs.',             'Resolved'),
(2, 2, 'Computer not starting',   'Lab 3',              'PC number 14 does not start when the power button is pressed.', 'Pending');
