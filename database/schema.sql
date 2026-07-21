-- =============================================
-- Database Schema for CV Multi-User Application
-- =============================================

-- Create database
CREATE DATABASE IF NOT EXISTS cv_multiuser CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cv_multiuser;

-- =============================================
-- Table: users
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    is_admin TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_data
-- =============================================
CREATE TABLE IF NOT EXISTS cv_data (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    photo VARCHAR(255) DEFAULT 'foto.jpg',
    title VARCHAR(100) DEFAULT 'Mahasiswa Teknik Informatika',
    university VARCHAR(100) DEFAULT 'Universitas Bale Bandung',
    phone VARCHAR(20),
    email VARCHAR(100),
    instagram VARCHAR(100),
    github VARCHAR(100),
    profile_text TEXT,
    ipk DECIMAL(3,2) DEFAULT 0.00,
    semester INT DEFAULT 1,
    has_scholarship TINYINT(1) DEFAULT 0,
    scholarship_name VARCHAR(100) DEFAULT 'Beasiswa KIP Kuliah',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_cv (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_skills
-- =============================================
CREATE TABLE IF NOT EXISTS cv_skills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    skill_name VARCHAR(100) NOT NULL,
    skill_percentage INT DEFAULT 0,
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_achievements
-- =============================================
CREATE TABLE IF NOT EXISTS cv_achievements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    achievement_text TEXT NOT NULL,
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_education
-- =============================================
CREATE TABLE IF NOT EXISTS cv_education (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    institution VARCHAR(200) NOT NULL,
    degree VARCHAR(100) NOT NULL,
    period VARCHAR(50) NOT NULL,
    description TEXT,
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_organizations
-- =============================================
CREATE TABLE IF NOT EXISTS cv_organizations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    position VARCHAR(200) NOT NULL,
    organization VARCHAR(200) NOT NULL,
    period VARCHAR(50) NOT NULL,
    responsibilities TEXT,
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: cv_certifications
-- =============================================
CREATE TABLE IF NOT EXISTS cv_certifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    cert_name VARCHAR(200) NOT NULL,
    cert_source VARCHAR(100) NOT NULL,
    icon_class VARCHAR(50) DEFAULT 'fa-solid fa-certificate',
    display_order INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_order (user_id, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Table: settings
-- =============================================
CREATE TABLE IF NOT EXISTS settings (
    setting_key VARCHAR(50) PRIMARY KEY,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================
-- Insert Default Settings
-- =============================================
INSERT INTO settings (setting_key, setting_value) VALUES 
('default_cv_username', 'imam_rizki'),
('site_title', 'CV Multi-User Platform'),
('allow_registration', '1')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);

-- =============================================
-- Insert Default Admin User
-- Password: admin123 (hashed with PASSWORD_DEFAULT)
-- =============================================
INSERT INTO users (username, email, password, full_name, is_admin) VALUES 
('admin', 'admin@cv.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 1)
ON DUPLICATE KEY UPDATE username = VALUES(username);

-- =============================================
-- Insert Sample User: Imam Rizki Saputra
-- Password: imam123 (hashed with PASSWORD_DEFAULT)
-- =============================================
INSERT INTO users (username, email, password, full_name, is_admin) VALUES 
('imam_rizki', 'imamrizkysyahputra123@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Imam Rizki Saputra', 0)
ON DUPLICATE KEY UPDATE username = VALUES(username);

-- Get the user_id for imam_rizki
SET @imam_id = (SELECT id FROM users WHERE username = 'imam_rizki');

-- =============================================
-- Insert CV Data for Imam Rizki
-- =============================================
INSERT INTO cv_data (user_id, photo, title, university, phone, email, instagram, github, profile_text, ipk, semester, has_scholarship, scholarship_name) VALUES 
(@imam_id, 'foto.jpg', 'Mahasiswa Teknik Informatika', 'Universitas Bale Bandung', '+62 831 7623 5143', 'imamrizkysyahputra123@gmail.com', '@imamrzky.s', 'github.com/imamrzkys', 
'Mahasiswa Teknik Informatika semester 6 dengan IPK 3,52 dan penerima Beasiswa KIP Kuliah. Aktif dalam organisasi kampus sebagai Menteri Pemuda & Olahraga dan Sekretaris BEM FTI, serta saat ini menjabat sebagai Ketua Futsal Universitas Bale Bandung. Memiliki minat kuat pada operasional sepak bola profesional serta pemanfaatan teknologi dan analisis data dalam mendukung pengambilan keputusan pertandingan. Berorientasi pada pengembangan karier di bidang Football Operations dan sistem VAR.',
3.52, 6, 1, 'Beasiswa KIP Kuliah')
ON DUPLICATE KEY UPDATE profile_text = VALUES(profile_text);

-- =============================================
-- Insert Skills for Imam Rizki
-- =============================================
INSERT INTO cv_skills (user_id, skill_name, skill_percentage, display_order) VALUES 
(@imam_id, 'Leadership & Team Coordination', 90, 1),
(@imam_id, 'Manajemen Operasional Kegiatan', 85, 2),
(@imam_id, 'Microsoft Excel & Data Management', 80, 3),
(@imam_id, 'Problem Solving & Analytical Thinking', 82, 4),
(@imam_id, 'HTML, CSS, JavaScript', 70, 5),
(@imam_id, 'Cloud Computing & AWS', 60, 6)
ON DUPLICATE KEY UPDATE skill_name = VALUES(skill_name);

-- =============================================
-- Insert Achievements for Imam Rizki
-- =============================================
INSERT INTO cv_achievements (user_id, achievement_text, display_order) VALUES 
(@imam_id, 'Juara 3 Inspire Association Cup 2018 (Tingkat Provinsi)', 1),
(@imam_id, 'Juara 3 Turnamen Paskhas TNI AU 2019 (Tingkat Kabupaten)', 2),
(@imam_id, 'Juara 2 Trofeo Ciwet Cup 2021 (Tingkat Kabupaten)', 3),
(@imam_id, 'Juara 1 Kamojang Cup 2023', 4),
(@imam_id, 'Juara Liga 2 Futsal Ramadhan Majalaya 2024', 5),
(@imam_id, 'Juara 1 SCL Cup U-23 2024', 6),
(@imam_id, 'Team Fairplay Euro Futsal 2025 — Universitas Bale Bandung', 7)
ON DUPLICATE KEY UPDATE achievement_text = VALUES(achievement_text);

-- =============================================
-- Insert Organizations for Imam Rizki
-- =============================================
INSERT INTO cv_organizations (user_id, position, organization, period, responsibilities, display_order) VALUES 
(@imam_id, 'Menteri Pemuda & Olahraga', 'BEM FTI', '2023 — 2024', 'Mengelola program kegiatan olahraga fakultas|Mengkoordinasikan event kompetisi mahasiswa|Mengatur administrasi dan pelaporan kegiatan', 1),
(@imam_id, 'Sekretaris', 'BEM Fakultas Teknologi Informasi', '2025 — 2026', 'Mengelola administrasi organisasi|Menyusun proposal dan laporan kegiatan|Koordinasi lintas divisi', 2),
(@imam_id, 'Ketua Umum Futsal', 'Universitas Bale Bandung', '2026 — Sekarang', 'Mengatur jadwal latihan dan pertandingan|Mengelola strategi tim dan koordinasi pemain|Representasi tim dalam kompetisi antar universitas', 3)
ON DUPLICATE KEY UPDATE position = VALUES(position);

-- =============================================
-- Insert Certifications for Imam Rizki
-- =============================================
INSERT INTO cv_certifications (user_id, cert_name, cert_source, icon_class, display_order) VALUES 
(@imam_id, 'Introduction to Microsoft Excel', 'Coursera', 'fa-solid fa-file-excel', 1),
(@imam_id, 'Finding, Sorting & Filtering Data in Excel', 'Coursera', 'fa-solid fa-filter', 2),
(@imam_id, 'Belajar Dasar Cloud & Gen AI di AWS', 'AWS Academy', 'fa-solid fa-cloud', 3),
(@imam_id, 'Belajar Dasar Pemrograman JavaScript', 'Dicoding', 'fa-brands fa-js', 4),
(@imam_id, 'Programming Logic 101', 'Dicoding', 'fa-solid fa-microchip', 5)
ON DUPLICATE KEY UPDATE cert_name = VALUES(cert_name);

-- =============================================
-- Done!
-- =============================================
