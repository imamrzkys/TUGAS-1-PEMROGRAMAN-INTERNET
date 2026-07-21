# Platform CV Multi-User Berbasis Web

Platform curriculum vitae profesional berbasis web dengan desain neobrutalism yang memungkinkan banyak pengguna untuk membuat dan mengelola CV secara daring dengan URL personal yang unik.

[![PHP](https://img.shields.io/badge/PHP-7.4+-blue)](https://php.net)
[![MySQL](https://img.shields.io/badge/MySQL-5.7+-orange)](https://mysql.com)
[![License](https://img.shields.io/badge/license-MIT-green)](LICENSE)

**Pengembang:** Imam Rizki Saputra  
**Institusi:** Universitas Bale Bandung  
**Program Studi:** Teknik Informatika  
**Mata Kuliah:** Pemrograman Internet  

---

## Daftar Isi

- [Tentang Proyek](#tentang-proyek)
- [Fitur Utama](#fitur-utama)
- [Teknologi yang Digunakan](#teknologi-yang-digunakan)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Struktur Proyek](#struktur-proyek)
- [Struktur URL](#struktur-url)
- [Skema Database](#skema-database)
- [Sistem Desain](#sistem-desain)
- [Keamanan](#keamanan)
- [Panduan Deployment](#panduan-deployment)
- [Lisensi](#lisensi)
- [Kontak](#kontak)

---

## Tentang Proyek

Platform CV Multi-User merupakan aplikasi web full-stack yang dirancang untuk memudahkan pengguna dalam membuat, mengelola, dan menampilkan curriculum vitae secara profesional melalui internet. Aplikasi ini mengimplementasikan konsep desain neobrutalism yang modern dengan fokus pada pengalaman pengguna yang intuitif dan responsif.

### Tujuan Pengembangan

1. Menyediakan platform digital untuk pembuatan CV yang dapat diakses secara publik
2. Mengimplementasikan sistem autentikasi dan otorisasi berbasis peran (role-based access control)
3. Menerapkan prinsip-prinsip keamanan aplikasi web modern
4. Menghadirkan antarmuka pengguna yang menarik dengan desain neobrutalism

---

## Fitur Utama

### A. Fitur Antarmuka Pengguna (Frontend)

#### 1. Desain Neobrutalism
- **Palet Warna Bold**: Penggunaan warna-warna tegas seperti Emas (#FFD700), Merah (#FF6B6B), Cyan (#4ECDC4), dan Ungu (#A78BFA)
- **Tipografi Tebal**: Font Space Grotesk dengan bobot 800-900 untuk kesan modern dan kuat
- **Bayangan Brutal**: Efek bayangan 8px offset tanpa blur untuk kesan tegas
- **Border Tebal**: Garis pembatas 3px solid pada semua elemen
- **Animasi Interaktif**: Efek bounce, shake, dan transisi smooth pada berbagai komponen

#### 2. Mode Tema
- Dukungan mode terang dan gelap dengan toggle switch
- Persistensi preferensi tema menggunakan localStorage
- Transisi halus antar mode tema

#### 3. Desain Responsif
- Optimasi tampilan untuk desktop (>968px)
- Adaptasi layout untuk tablet (768px-968px)  
- Interface mobile-friendly (<768px)

### B. Fitur Sistem Autentikasi

#### 1. Keamanan Tingkat Tinggi
- Enkripsi password menggunakan algoritma bcrypt
- Validasi input untuk mencegah SQL injection
- Perlindungan XSS (Cross-Site Scripting) dengan htmlspecialchars()
- Manajemen sesi berbasis PHP session

#### 2. Kontrol Akses Berbasis Peran
- **Role Administrator**: Pengelolaan pengguna, pengaturan sistem
- **Role User**: Pengelolaan CV personal, preview CV publik

### C. Fitur Dashboard Pengguna

#### 1. Panel Informasi
- Statistik CV (IPK, Semester, Status Beasiswa)
- URL CV personal yang dapat dibagikan
- Akses cepat ke fitur edit dan preview

#### 2. Pengelolaan Profil CV
- **Informasi Personal**: Nama, gelar, institusi pendidikan
- **Data Kontak**: Telepon, email, media sosial
- **Deskripsi Profil**: Narasi diri yang komprehensif
- **Keahlian**: Daftar kemampuan dengan persentase tingkat penguasaan
- **Prestasi**: Daftar pencapaian dan penghargaan
- **Pengalaman Organisasi**: Riwayat keterlibatan organisasi
- **Sertifikasi**: Daftar sertifikat profesional
- **Riwayat Pendidikan**: Detail pendidikan formal

### D. Fitur Panel Administrator

#### 1. Manajemen Pengguna
- Menampilkan daftar seluruh pengguna terdaftar
- Statistik pengguna (total user, admin)
- Kemampuan menghapus akun pengguna (non-admin)
- Akses langsung ke CV pengguna

#### 2. Pengaturan Sistem
- Konfigurasi CV default untuk halaman beranda
- Manajemen konten platform

### E. Fitur Tampilan CV Publik

#### 1. URL Bersih
- Format URL: `/username` (SEO-friendly)
- Clean URL tanpa parameter query string

#### 2. Komponen CV Lengkap
- Sidebar informasi personal dengan foto profil
- Bagian profil dengan badge informatif
- Card pendidikan dengan statistik akademik
- Grid pengalaman organisasi
- Daftar sertifikasi dengan ikon
- Progress bar keahlian dengan animasi
- Daftar prestasi dengan ikon trophy
- Footer dengan tautan media sosial

---

## Teknologi yang Digunakan

### Backend
- **PHP 7.4+**: Server-side scripting language
- **MySQL 5.7+**: Sistem manajemen basis data relasional

### Frontend
- **HTML5**: Struktur konten semantik
- **CSS3**: Styling dengan sistem desain neobrutalism
- **JavaScript (Vanilla)**: Interaksi client-side tanpa framework

### Server
- **Apache HTTP Server**: Web server dengan mod_rewrite
- **mod_rewrite**: URL rewriting untuk clean URLs

### Desain
- **Neobrutalism**: Filosofi desain dengan elemen brutal dan bold
- **Google Fonts**: Space Grotesk untuk tipografi
- **Font Awesome 6**: Library ikon vektor

---

## Persyaratan Sistem

### Software
- Apache HTTP Server 2.4+ dengan mod_rewrite enabled
- PHP versi 7.4 atau lebih tinggi
- MySQL versi 5.7 atau lebih tinggi
- Web browser modern (Chrome, Firefox, Safari, Edge)

### Hardware (Minimum)
- Prosesor: 1 GHz atau lebih cepat
- RAM: 512 MB
- Storage: 100 MB ruang kosong

---

## Instalasi

### 1. Persiapan Environment

Pastikan Apache, PHP, dan MySQL telah terinstal dan berjalan (gunakan XAMPP, WAMP, atau LAMP).

### 2. Clone Repository

```bash
git clone https://github.com/imamrzkys/TUGAS-1-PEMROGRAMAN-INTERNET.git
cd TUGAS-1-PEMROGRAMAN-INTERNET
```

### 3. Konfigurasi Database

#### a. Buat Database

```bash
mysql -u root -p
```

```sql
CREATE DATABASE cv_multiuser CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cv_multiuser;
SOURCE database/schema.sql;
EXIT;
```

#### b. Konfigurasi Koneksi

Edit file `config/database.php`:

```php
<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Sesuaikan dengan user MySQL Anda
define('DB_PASS', '');              // Sesuaikan dengan password MySQL Anda
define('DB_NAME', 'cv_multiuser');
?>
```

### 4. Setup Apache

#### a. Copy Project ke htdocs

```bash
# Windows (XAMPP)
copy project ke C:\xampp\htdocs\project_cv\

# Linux
sudo cp -r . /var/www/html/project_cv/
```

#### b. Aktifkan mod_rewrite

**Windows (XAMPP):**
- Buka `C:\xampp\apache\conf\httpd.conf`
- Uncomment: `LoadModule rewrite_module modules/mod_rewrite.so`
- Restart Apache

**Linux:**
```bash
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 5. Akses Aplikasi

Buka web browser dan akses:
```
http://localhost/project_cv/
```

### 6. Akun Default

Setelah import `schema.sql`, gunakan akun berikut:

| Peran | Username | Password |
|-------|----------|----------|
| Administrator | `admin` | `admin123` |
| User | `imam_rizki` | `imam123` |

**⚠️ PENTING:** Segera ubah password default setelah instalasi pertama.

---

## Struktur Proyek

```
project_cv/
├── admin/                          # Modul panel administrator
│   └── index.php                   # Dashboard admin & manajemen user
│
├── assets/                         # Asset statis (CSS, JS, gambar)
│   └── css/
│       ├── backend.css            # Stylesheet backend (dashboard/admin)
│       └── style.css              # Stylesheet frontend (CV publik)
│
├── config/                         # File konfigurasi
│   ├── database.php               # Konfigurasi koneksi database
│   └── session.php                # Fungsi autentikasi & manajemen sesi
│
├── database/                       # Script database
│   └── schema.sql                 # Skema database & data sample
│
├── uploads/                        # Direktori upload file user
│   └── .gitkeep                   # Placeholder untuk Git
│
├── .htaccess                       # Konfigurasi URL rewriting Apache
├── .gitignore                      # File/folder yang diabaikan Git
├── dashboard.php                   # Dashboard pengguna
├── edit_profile.php                # Form edit profil CV
├── foto.jpg                        # Foto profil default
├── index.html                      # Template CV statis
├── index.php                       # Halaman beranda (CV default)
├── login.php                       # Halaman login & registrasi
├── script.js                       # JavaScript frontend
├── style.css                       # Stylesheet CV publik
├── view_cv.php                     # Viewer CV dinamis
├── vercel.json                     # Konfigurasi deployment Vercel
├── DEPLOYMENT.md                   # Panduan deployment
├── LICENSE                         # Lisensi MIT
└── README.md                       # Dokumentasi proyek
```

---

## Struktur URL

Platform ini mengimplementasikan clean URL dengan bantuan Apache mod_rewrite.

### URL Publik (Tanpa Autentikasi)

| URL | Fungsi | Keterangan |
|-----|--------|------------|
| `/` | Halaman beranda | Menampilkan CV default yang ditentukan admin |
| `/login.php` | Autentikasi | Halaman login dan registrasi |
| `/{username}` | CV publik | Menampilkan CV user berdasarkan username |

**Contoh:**
```
http://localhost/project_cv/
http://localhost/project_cv/login.php
http://localhost/project_cv/imam_rizki
```

### URL Terproteksi (Memerlukan Autentikasi)

#### A. Area User

| URL | Fungsi | Keterangan |
|-----|--------|------------|
| `/dashboard.php` | Dashboard user | Panel kontrol personal dengan statistik |
| `/edit_profile.php` | Edit profil | Form lengkap untuk mengelola data CV |

#### B. Area Administrator

| URL | Fungsi | Keterangan |
|-----|--------|------------|
| `/admin/` | Panel admin | Dashboard administrasi sistem |

---

## Skema Database

### Struktur Database

**Nama Database:** `cv_multiuser`  
**Character Set:** utf8mb4  
**Collation:** utf8mb4_unicode_ci

### Tabel-tabel

#### 1. `users`
Menyimpan data akun pengguna dan kredensial autentikasi.

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `username` (VARCHAR(50), UNIQUE)
- `email` (VARCHAR(100), UNIQUE)
- `password` (VARCHAR(255)) - Hash bcrypt
- `full_name` (VARCHAR(100))
- `is_admin` (TINYINT(1)) - 0=user, 1=admin
- `created_at` (TIMESTAMP)

#### 2. `cv_data`
Menyimpan informasi utama CV pengguna.

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `user_id` (INT, FOREIGN KEY → users.id)
- `photo` (VARCHAR(255))
- `title` (VARCHAR(100))
- `university` (VARCHAR(100))
- `phone` (VARCHAR(20))
- `email` (VARCHAR(100))
- `instagram` (VARCHAR(50))
- `github` (VARCHAR(100))
- `profile_text` (TEXT)
- `ipk` (DECIMAL(3,2))
- `semester` (INT)
- `has_scholarship` (TINYINT(1))
- `scholarship_name` (VARCHAR(100))

#### 3. `cv_skills`
Menyimpan daftar keahlian dengan persentase penguasaan.

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `user_id` (INT, FOREIGN KEY → users.id)
- `skill_name` (VARCHAR(100))
- `skill_percentage` (INT)
- `display_order` (INT)

#### 4. `cv_achievements`
Menyimpan daftar prestasi dan penghargaan.

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `user_id` (INT, FOREIGN KEY → users.id)
- `achievement_text` (TEXT)
- `display_order` (INT)

#### 5. `cv_organizations`
Menyimpan pengalaman organisasi.

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `user_id` (INT, FOREIGN KEY → users.id)
- `position` (VARCHAR(100))
- `organization` (VARCHAR(100))
- `period` (VARCHAR(50))
- `responsibilities` (TEXT)
- `display_order` (INT)

#### 6. `cv_certifications`
Menyimpan sertifikasi profesional.

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `user_id` (INT, FOREIGN KEY → users.id)
- `cert_name` (VARCHAR(200))
- `cert_source` (VARCHAR(100))
- `icon_class` (VARCHAR(50))
- `display_order` (INT)

#### 7. `cv_education`
Menyimpan riwayat pendidikan formal.

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `user_id` (INT, FOREIGN KEY → users.id)
- `institution` (VARCHAR(100))
- `degree` (VARCHAR(100))
- `field_of_study` (VARCHAR(100))
- `start_year` (INT)
- `end_year` (INT)
- `ipk` (DECIMAL(3,2))

#### 8. `settings`
Menyimpan konfigurasi aplikasi.

**Kolom:**
- `id` (INT, PRIMARY KEY, AUTO_INCREMENT)
- `setting_key` (VARCHAR(50), UNIQUE)
- `setting_value` (TEXT)

### Relasi Antar Tabel

```
users (1) ──── (1) cv_data
users (1) ──── (*) cv_skills
users (1) ──── (*) cv_achievements
users (1) ──── (*) cv_organizations
users (1) ──── (*) cv_certifications
users (1) ──── (*) cv_education
```

---

## Sistem Desain

### Filosofi Desain: Neobrutalism

Neobrutalism merupakan pendekatan desain yang mengutamakan kesederhanaan, kejujuran visual, dan keberanian dalam penggunaan elemen-elemen desain.

### Palet Warna

| Nama | Kode Hex | Penggunaan |
|------|----------|------------|
| Primary | #000000 | Teks utama, border, background gelap |
| Accent | #FFD700 | Highlight, sidebar, button accent |
| Secondary | #FF6B6B | Card education, alert, hover effects |
| Tertiary | #4ECDC4 | Label section, success message |
| Quaternary | #A78BFA | Achievement cards, link hover |
| Background | #FAFAFA | Background halaman |
| Card | #FFFFFF | Background card dan container |

### Tipografi

**Font Family:** Space Grotesk (Google Fonts)

| Elemen | Font Weight | Font Size | Transformasi |
|--------|-------------|-----------|--------------|
| Body | 500 | 16px | - |
| Label | 700-800 | 12-14px | UPPERCASE |
| Heading H1 | 900 | 48px | UPPERCASE |
| Heading H2 | 900 | 32-42px | UPPERCASE |
| Heading H3 | 900 | 22-28px | UPPERCASE |

**Karakteristik:**
- Letter-spacing negatif (-2px) untuk heading besar
- Letter-spacing positif (1-2px) untuk label
- Line-height 1.2 untuk heading
- Line-height 1.6 untuk body text

### Elemen Styling

#### Borders
- **Ketebalan:** 3px solid
- **Warna:** Hitam (#000000) untuk mode terang, Putih (#FFFFFF) untuk mode gelap
- **Bentuk:** Rectangular (tanpa border-radius)

#### Shadows
- **Normal:** 8px 8px 0px #000000 (offset, no blur)
- **Hover:** 12px 12px 0px #000000
- **Active:** 4px 4px 0px #000000
- **Prinsip:** Brutal shadows tanpa blur effect

#### Animasi

**1. Avatar Bounce**
```css
animation: bounce 2s ease-in-out infinite;
```

**2. Theme Toggle Shake**
```css
animation: shake 3s ease-in-out infinite;
```

**3. Progress Bar Stripes**
```css
animation: stripeMove 1s linear infinite;
```

**4. Card Hover Transform**
```css
transform: translate(-4px, -4px);
box-shadow: 12px 12px 0px #000000;
```

### Responsive Breakpoints

| Breakpoint | Ukuran | Layout |
|------------|--------|--------|
| Desktop | >968px | Sidebar fixed 280px, main content flex |
| Tablet | 768px-968px | Sidebar relative, 2-column grid |
| Mobile | <768px | Single column, stacked layout |

---

## Keamanan

### Implementasi Keamanan

#### 1. Enkripsi Password
```php
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
```
- Algoritma: Bcrypt
- Salt: Auto-generated per password
- Cost: Default PHP (10)

#### 2. Prepared Statements
```php
$stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
```
- Mencegah SQL Injection
- Parameterized queries untuk semua database operations

#### 3. XSS Protection
```php
echo htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');
```
- Escape semua user input sebelum output
- Konversi special characters ke HTML entities

#### 4. Session Management
```php
session_start();
session_regenerate_id(true); // Regenerate session ID
```
- Session timeout handling
- Session hijacking prevention
- Secure session configuration

#### 5. Access Control
```php
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: /project_cv/login.php');
        exit();
    }
}
```
- Role-based access control (RBAC)
- Route protection per peran pengguna

### Best Practices
- ✅ Validasi input di server-side
- ✅ Sanitasi output untuk mencegah XSS
- ✅ Prepared statements untuk database queries
- ✅ HTTPS untuk production environment
- ✅ Regular security updates

---

## Panduan Deployment

Untuk panduan lengkap deployment ke berbagai platform (Vercel, PHP Hosting, VPS), silakan lihat:

📄 **[DEPLOYMENT.md](DEPLOYMENT.md)**

### Quick Start

**Opsi 1: PHP Hosting Tradisional (Recommended)**
1. Upload files via FTP/cPanel
2. Import `database/schema.sql`
3. Update `config/database.php`
4. Akses domain Anda

**Opsi 2: Vercel + PlanetScale**
1. Setup PlanetScale database
2. Set environment variables
3. Deploy: `vercel`

---

## Lisensi

Proyek ini dilisensikan di bawah [MIT License](LICENSE).

Anda bebas untuk:
- ✅ Menggunakan proyek untuk keperluan komersial
- ✅ Memodifikasi source code
- ✅ Mendistribusikan
- ✅ Menggunakan secara privat

Dengan ketentuan:
- ⚠️ Menyertakan copyright notice dan lisensi
- ⚠️ Tidak ada garansi

---

## Kontak

**Pengembang:** Imam Rizki Saputra

**Akademik:**
- **Institusi:** Universitas Bale Bandung
- **Program Studi:** Teknik Informatika, S1
- **Semester:** 6
- **Mata Kuliah:** Pemrograman Internet
- **Dosen Pengampu:** Cecep Suwanda, S.Si., M.Kom.

**Kontak:**
- **Email:** imamrizkysyahputra123@gmail.com
- **GitHub:** [@imamrzkys](https://github.com/imamrzkys)
- **Instagram:** [@imamrzky.s](https://instagram.com/imamrzky.s)

---

## Ucapan Terima Kasih

Terima kasih kepada:
- **Cecep Suwanda, S.Si., M.Kom.** - Dosen Pengampu Mata Kuliah Pemrograman Internet
- **Universitas Bale Bandung** - Fakultas Teknologi Informasi
- **Komunitas Open Source** - Untuk tool dan framework yang digunakan
- **[Neobrutalism.dev](https://www.neobrutalism.dev/)** - Inspirasi sistem desain

---

**Dibuat dengan ❤️ untuk Pemrograman Internet - Universitas Bale Bandung**

**© 2026 Imam Rizki Saputra. All rights reserved.**


---

## 🚀 Quick Start

### Prerequisites
- Apache server with mod_rewrite enabled
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Local Installation

1. **Clone repository**
```bash
git clone https://github.com/imamrzkys/TUGAS-1-PEMROGRAMAN-INTERNET.git
cd TUGAS-1-PEMROGRAMAN-INTERNET
```

2. **Setup database**
```bash
mysql -u root -p
```
```sql
CREATE DATABASE cv_multiuser;
USE cv_multiuser;
SOURCE database/schema.sql;
```

3. **Configure database**
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cv_multiuser');
```

4. **Setup Apache**
- Copy project to `htdocs/project_cv/`
- Ensure mod_rewrite is enabled
- Restart Apache

5. **Access application**
```
http://localhost/project_cv/
```

### Default Accounts
After importing `schema.sql`:

| Role | Username | Password |
|------|----------|----------|
| Admin | `admin` | `admin123` |
| User | `imam_rizki` | `imam123` |

---

## 📂 Project Structure

```
project_cv/
├── admin/                    # Admin dashboard
│   └── index.php            # User management & settings
├── assets/
│   └── css/
│       ├── backend.css      # Backend (dashboard/admin) styling
│       └── style.css        # Frontend (public CV) styling  
├── config/
│   ├── database.php         # Database connection
│   └── session.php          # Session & authentication functions
├── database/
│   └── schema.sql           # Database schema with sample data
├── uploads/                 # User photo uploads (future feature)
├── .htaccess                # URL rewriting rules
├── dashboard.php            # User dashboard
├── edit_profile.php         # Edit CV profile
├── foto.jpg                 # Default profile photo
├── index.html               # Static CV template
├── index.php                # Homepage (shows default CV)
├── login.php                # Login & register page
├── script.js                # Frontend JavaScript
├── style.css                # Public CV styling
├── vercel.json              # Vercel deployment config
├── view_cv.php              # Dynamic CV viewer
└── README.md                # Documentation
```

---

## 🎯 URL Structure

| Route | Description | Auth Required |
|-------|-------------|---------------|
| `/` | Default CV (homepage) | ❌ |
| `/login.php` | Login & Register | ❌ |
| `/{username}` | Public CV view | ❌ |
| `/dashboard.php` | User dashboard | ✅ User |
| `/edit_profile.php` | Edit CV | ✅ User |
| `/admin/` | Admin panel | ✅ Admin |

**Examples:**
- `http://localhost/project_cv/` - Shows default CV
- `http://localhost/project_cv/login.php` - Login page
- `http://localhost/project_cv/imam_rizki` - Imam's CV
- `http://localhost/project_cv/dashboard.php` - User dashboard (login required)
- `http://localhost/project_cv/admin/` - Admin panel (admin login required)

---

## 🗄️ Database Schema

**Database:** `cv_multiuser`

**8 Tables:**
1. `users` - User accounts & authentication
2. `cv_data` - Main CV information
3. `cv_skills` - Skills with percentage ratings
4. `cv_achievements` - Awards & achievements
5. `cv_organizations` - Organization experience
6. `cv_certifications` - Professional certifications
7. `cv_education` - Education history
8. `settings` - Application configuration

---

## 🎨 Neobrutalism Design System

### Colors
- **Primary:** Black (#000000)
- **Accent:** Gold (#FFD700)
- **Secondary:** Red (#FF6B6B)
- **Tertiary:** Cyan (#4ECDC4)
- **Quaternary:** Purple (#A78BFA)

### Typography
- **Font:** Space Grotesk
- **Weights:** 500 (body), 700-800 (labels), 900 (headings)
- **Style:** UPPERCASE headings with negative letter-spacing

### Styling
- **Borders:** 3px solid black (no rounded corners)
- **Shadows:** 8px 8px 0px black (brutal, no blur)
- **Hover:** 12px 12px 0px black + translate
- **Animations:** Bounce, shake, striped patterns, hover effects

---

## 🛠️ Tech Stack

- **Backend:** PHP 7.4+
- **Database:** MySQL 5.7+
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Server:** Apache with mod_rewrite
- **Design:** Neobrutalism (inspired by [neobrutalism.dev](https://www.neobrutalism.dev/))
- **Fonts:** Google Fonts (Space Grotesk)
- **Icons:** Font Awesome 6

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👤 Author

**Imam Rizki Saputra**
- University: Universitas Bale Bandung
- Program: S1 Teknik Informatika
- Course: Pemrograman Internet
- Lecturer: Cecep Suwanda, S.Si., M.Kom.
- GitHub: [@imamrzkys](https://github.com/imamrzkys)
- Email: imamrizkysyahputra123@gmail.com

---

## 🙏 Acknowledgments

- Cecep Suwanda, S.Si., M.Kom. - Course Instructor
- Universitas Bale Bandung - Fakultas Teknologi Informasi
- [Neobrutalism.dev](https://www.neobrutalism.dev/) - Design inspiration
- Google Fonts & Font Awesome for design resources

---

**⭐ If you find this project useful, please consider giving it a star!**

---

## 📸 Screenshots

### Public CV View
Modern neobrutalism CV with bold colors and brutal shadows.

### Login Page
Clean authentication interface with neobrutalism styling.

### User Dashboard
Personal control panel with statistics and quick actions.

### Admin Panel
Complete user management with statistics and configuration.

---

**Made with ❤️ for Pemrograman Internet - Universitas Bale Bandung**


---

## 📋 Struktur Aplikasi

```
project_cv/
├── admin/                      # Admin dashboard
│   └── index.php              # Panel admin (user management, settings)
├── assets/
│   └── css/
│       └── dashboard.css      # Styling dashboard & admin
├── config/
│   ├── database.php           # Konfigurasi koneksi database
│   └── session.php            # Session management & auth functions
├── database/
│   └── schema.sql             # Database schema & sample data
├── uploads/                   # Folder upload foto (future feature)
├── .htaccess                  # URL rewriting rules
├── dashboard.php              # User dashboard
├── edit_profile.php           # Edit profil CV
├── foto.jpg                   # Foto profil default
├── index.html                 # Template CV statis (legacy)
├── index.php                  # Homepage (redirect ke CV default)
├── login.php                  # Login & register page
├── script.js                  # JavaScript (dark mode, animations)
├── style.css                  # Styling CV (public view)
├── view_cv.php                # Dynamic CV viewer
├── INSTALLATION.md            # Panduan instalasi detail
└── README.md                  # Dokumentasi ini
```

---

## 📋 Quick Start

### Prerequisites
- Apache server with mod_rewrite
- PHP 7.4+
- MySQL 5.7+

### Installation

1. **Clone repository**
```bash
git clone https://github.com/imamrzkys/TUGAS-1-PEMROGRAMAN-INTERNET.git
cd TUGAS-1-PEMROGRAMAN-INTERNET
```

2. **Setup database**
```bash
# Import database/schema.sql to MySQL
mysql -u root -p < database/schema.sql
```

3. **Configure database connection**
Edit `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'cv_multiuser');
```

4. **Access application**
```
http://localhost/project_cv/
```

### Default Accounts
- **Admin**: username `admin` / password `admin123`
- **User**: username `imam_rizki` / password `imam123`

---

## 👥 Akun Default

| Username | Password | Role | URL Akses |
|----------|----------|------|-----------|
| `admin` | `admin123` | Admin | `/project_cv/admin/` |
| `imam_rizki` | `imam123` | User | `/project_cv/dashboard.php` |

**CV Public**:
- Imam Rizki: `http://localhost/project_cv/imam_rizki`
- Default: `http://localhost/project_cv/`

---

## 🎯 URL Access Mapping

| Fungsi | URL | Auth Required |
|--------|-----|---------------|
| Homepage (Default CV) | `/project_cv/` | ❌ |
| Login & Register | `/project_cv/login.php` | ❌ |
| View User CV | `/project_cv/{username}` | ❌ |
| User Dashboard | `/project_cv/dashboard.php` | ✅ User |
| Edit Profile | `/project_cv/edit_profile.php` | ✅ User |
| Admin Panel | `/project_cv/admin/` | ✅ Admin |

**Contoh**:
1. `http://localhost/project_cv/` → Menampilkan CV default (set by admin)
2. `http://localhost/project_cv/login.php` → Halaman login
3. `http://localhost/project_cv/imam_rizki` → CV Imam Rizki Saputra
4. `http://localhost/project_cv/admin/` → Admin dashboard

---

## 🗄️ Database Schema

### Tables:
1. **`users`** - Data user (username, email, password, role)
2. **`cv_data`** - Informasi CV utama (personal info, kontak, profil)
3. **`cv_skills`** - Keahlian dengan percentage bar
4. **`cv_achievements`** - Prestasi & penghargaan
5. **`cv_organizations`** - Pengalaman organisasi
6. **`cv_certifications`** - Sertifikasi
7. **`cv_education`** - Riwayat pendidikan
8. **`settings`** - Konfigurasi aplikasi (default CV, dll)

### Relasi:
```
users (1) ──< (1) cv_data
users (1) ──< (*) cv_skills
users (1) ──< (*) cv_achievements
users (1) ──< (*) cv_organizations
users (1) ──< (*) cv_certifications
```

## 🗄️ Database Schema

8 tables with relational structure:
- `users` - User accounts with authentication
- `cv_data` - Main CV information
- `cv_skills` - Skills with percentage ratings
- `cv_achievements` - Awards and achievements
- `cv_organizations` - Organization experience
- `cv_certifications` - Professional certifications
- `cv_education` - Education history
- `settings` - Application configuration

## 🔒 Security Features

- Password hashing with bcrypt (PASSWORD_DEFAULT)
- SQL injection prevention using prepared statements
- XSS protection with htmlspecialchars()
- Session-based authentication
- Role-based access control (Admin/User)

## 🛠️ Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Server**: Apache with mod_rewrite
- **Design**: Neobrutalism (inspired by [neobrutalism.dev](https://www.neobrutalism.dev/))
- **Fonts**: Google Fonts (Space Grotesk)
- **Icons**: Font Awesome 6

## 🎨 Design Features

### Neobrutalism Style
Desain modern dengan karakteristik:
- **Bold Colors**: Yellow (#FFD700), Red (#FF6B6B), Cyan (#4ECDC4), Purple (#A78BFA)
- **Thick Borders**: 3px solid black borders on all elements
- **Brutal Shadows**: 8px offset shadows without blur
- **Space Grotesk Font**: Bold typography with heavy weights (800-900)
- **Playful Animations**: Bouncing avatar, shaking theme toggle, striped progress bars
- **No Rounded Corners**: Pure rectangular shapes for brutal aesthetic

### Responsive Layout
- **Desktop**: Fixed sidebar with scrollable main content
- **Mobile**: Stacked layout with full-width sections
- **Dark Mode**: Complete color inversion with persistent theme storage

## 🌐 URL Structure

| Route | Access | Description |
|-------|--------|-------------|
| `/` | Public | Default CV (set by admin) |
| `/login.php` | Public | Authentication page |
| `/{username}` | Public | User's public CV |
| `/dashboard.php` | User | User dashboard |
| `/edit_profile.php` | User | Edit CV profile |
| `/admin/` | Admin | Admin panel |

## 🔧 Configuration

### Apache mod_rewrite
Ensure mod_rewrite is enabled in Apache:
```apache
LoadModule rewrite_module modules/mod_rewrite.so

<Directory "/path/to/project">
    AllowOverride All
</Directory>
```

### Database Connection
Configure in `config/database.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'your_user');
define('DB_PASS', 'your_password');
define('DB_NAME', 'cv_multiuser');
```

## 🚀 Deployment

### Production Checklist
- [ ] Change default admin password
- [ ] Update database credentials
- [ ] Enable HTTPS/SSL
- [ ] Set proper file permissions
- [ ] Configure error logging
- [ ] Backup database regularly

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👤 Author

**Imam Rizki Saputra**
- University: Universitas Bale Bandung
- Program: S1 Teknik Informatika
- GitHub: [@imamrzkys](https://github.com/imamrzkys)
- Email: imamrizkysyahputra123@gmail.com

## 🙏 Acknowledgments

- Cecep Suwanda, S.Si., M.Kom. - Course Instructor
- Universitas Bale Bandung - Fakultas Teknologi Informasi
- Google Fonts & Font Awesome for design resources

---

**⭐ If you find this project useful, please consider giving it a star!**
