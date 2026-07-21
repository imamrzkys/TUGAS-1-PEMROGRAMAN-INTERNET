# 🎓 CV Multi-User Platform

Platform CV profesional berbasis web yang memungkinkan multiple users untuk membuat dan mengelola CV online dengan URL personal yang unik.

**Demo**: [Live Demo](https://cv-platform-demo.vercel.app) (Coming Soon)  
**Author**: Imam Rizki Saputra  
**University**: Universitas Bale Bandung

## 🌟 Features

- 🔐 **Authentication System** - Secure login/register with bcrypt password hashing
- 👤 **User Dashboard** - Manage and edit CV profile
- 👑 **Admin Panel** - User management and platform settings
- 🌓 **Dark/Light Mode** - Theme toggle with localStorage persistence
- 📱 **Fully Responsive** - Optimized for desktop, tablet, and mobile
- 🎨 **Neobrutalism Design** - Bold colors, thick borders, brutal shadows
- ✨ **Smooth Animations** - Bounce effects, striped progress bars, hover transitions
- 🔗 **Clean URLs** - SEO-friendly URLs (e.g., `/username`)
- 🗄️ **MySQL Database** - Structured relational data storage
- 🛡️ **Security** - SQL injection protection, XSS prevention, session management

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
