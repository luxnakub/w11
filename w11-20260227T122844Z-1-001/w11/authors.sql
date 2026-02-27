-- Create Database
CREATE DATABASE IF NOT EXISTS w11_authors DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE w11_authors;

-- Create Authors Table
CREATE TABLE IF NOT EXISTS authors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prefix VARCHAR(50) NOT NULL COMMENT 'คำนำหน้าชื่อ',
    firstname VARCHAR(100) NOT NULL COMMENT 'ชื่อ',
    lastname VARCHAR(100) NOT NULL COMMENT 'นามสกุล',
    email VARCHAR(150) NOT NULL COMMENT 'อีเมล',
    phone VARCHAR(20) NOT NULL COMMENT 'โทรศัพท์',
    university VARCHAR(200) NOT NULL COMMENT 'มหาวิทยาลัย',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Sample Data
INSERT INTO authors (prefix, firstname, lastname, email, phone, university) VALUES
('ผศ.ดร.', 'สมชาย', 'วงศ์สวัสดิ์', 'somchai@email.com', '081-234-5678', 'มหาวิทยาลัยราชภัฏรำไพพรรณี'),
('รศ.ดร.', 'สมหญิง', 'จันทร์เพ็ญ', 'somying@email.com', '089-876-5432', 'มหาวิทยาลัยบูรพา'),
('อ.ดร.', 'วิชัย', 'ศรีสุข', 'wichai@email.com', '062-345-6789', 'มหาวิทยาลัยเกษตรศาสตร์'),
('ผศ.', 'นิตยา', 'สุขใจ', 'nittaya@email.com', '091-456-7890', 'จุฬาลงกรณ์มหาวิทยาลัย'),
('รศ.', 'ประยุทธ์', 'แก้วมณี', 'prayuth@email.com', '085-567-8901', 'มหาวิทยาลัยธรรมศาสตร์');
