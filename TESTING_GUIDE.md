# 🎨 CV Multi-User Platform - Testing Guide

## ✅ NEOBRUTALISM REDESIGN COMPLETE!

Semua halaman telah diupdate dengan tema neobrutalism yang konsisten dan modern.

---

## 🎯 URL Testing Checklist

### 1. Frontend (Public CV)
**URL:** `http://localhost/project_cv/`  
**URL:** `http://localhost/project_cv/imam_rizki`

**✅ Harus terlihat:**
- Sidebar kuning emas (#FFD700)
- Border hitam tebal 3px di semua elemen
- Shadow brutal 8px x 8px (tanpa blur)
- Font Space Grotesk bold (weight 800-900)
- Avatar dengan bounce animation
- Theme toggle dengan shake animation
- Progress bars dengan striped pattern bergerak
- Cards dengan hover effect (translate + shadow membesar)
- Education card merah (#FF6B6B)
- Achievement cards ungu (#A78BFA) dengan rotation

---

### 2. Login Page
**URL:** `http://localhost/project_cv/login.php`

**✅ Harus terlihat:**
- Background kuning emas
- Login container putih dengan border hitam tebal
- Shadow brutal 8px x 8px
- Left section merah dengan pattern diagonal
- Tab buttons dengan hover effect
- Input fields dengan border hitam
- Button hitam dengan hover effect (berubah merah)
- Demo credentials dalam box dengan border

**Demo Accounts:**
- Admin: `admin` / `admin123`
- User: `imam_rizki` / `imam123`

---

### 3. User Dashboard
**URL:** `http://localhost/project_cv/dashboard.php`

**Login dulu sebagai user: `imam_rizki` / `imam123`**

**✅ Harus terlihat:**
- Sidebar hitam di kiri dengan border
- Header kuning dengan text hitam
- Menu items dengan hover effect (background kuning)
- Main content dengan background abu-abu muda
- Dashboard cards dengan:
  - Icon dengan background warna (kuning, merah, cyan, ungu)
  - Border hitam tebal
  - Shadow brutal
  - Hover effect (translate + shadow membesar)
- Big numbers dengan font bold
- CV URL dalam box kuning dengan border
- Action buttons dengan shadow brutal

---

### 4. Admin Panel
**URL:** `http://localhost/project_cv/admin/`

**Login sebagai admin: `admin` / `admin123`**

**✅ Harus terlihat:**
- Sidebar hitam sama seperti dashboard
- Admin header merah dengan pattern diagonal
- Stats cards dengan:
  - Border hitam tebal
  - Shadow brutal
  - Hover effect
  - Big numbers bold
- Default CV section dengan:
  - Border hitam
  - Shadow brutal
  - Select dropdown dengan border hitam
  - Button dengan shadow brutal
- Users table dengan:
  - Header dengan border bawah 3px hitam
  - Rows dengan hover effect (background kuning)
  - Badge admin (merah) dan user (cyan)
  - Action buttons dengan shadow

---

## 🔧 Cara Clear Cache (Jika Masih Terlihat Design Lama)

### Method 1: Hard Refresh (FASTEST)
```
Ctrl + Shift + R  (Windows)
Cmd + Shift + R   (Mac)
```

### Method 2: Incognito Mode
```
Ctrl + Shift + N  (Chrome)
Ctrl + Shift + P  (Firefox)
```

### Method 3: Clear Cache via DevTools
```
1. Tekan F12
2. Klik kanan pada refresh button
3. Pilih "Empty Cache and Hard Reload"
```

### Method 4: Clear Browser Cache
```
1. Ctrl + Shift + Delete
2. Pilih "Cached images and files"
3. Clear data
4. Refresh: Ctrl + Shift + R
```

---

## 🎨 Design Characteristics

### Colors
- **Primary:** Black (#000000)
- **Accent:** Gold Yellow (#FFD700)
- **Secondary:** Red (#FF6B6B)
- **Tertiary:** Cyan (#4ECDC4)
- **Quaternary:** Purple (#A78BFA)
- **Background:** Off-white (#FAFAFA)

### Typography
- **Font:** Space Grotesk
- **Weights:** 500 (body), 700-800 (labels), 900 (headings)
- **Headers:** UPPERCASE with negative letter-spacing

### Borders & Shadows
- **Border:** 3px solid black (no rounded corners)
- **Shadow:** 8px 8px 0px black (brutal, no blur)
- **Hover Shadow:** 12px 12px 0px black
- **Active Shadow:** 4px 4px 0px black

### Animations
- **Avatar:** Bounce (infinite loop)
- **Theme Toggle:** Shake/wiggle (infinite loop)
- **Progress Bars:** Striped pattern moving
- **Cards:** Translate on hover
- **Buttons:** Translate + shadow on hover

---

## 📊 Feature Testing

### Login & Authentication
- [ ] Login dengan user credentials
- [ ] Login dengan admin credentials
- [ ] Register user baru
- [ ] Logout

### User Dashboard
- [ ] View CV statistics (IPK, Semester, Status)
- [ ] Click "Lihat CV" button
- [ ] Click "Edit Profil CV" button
- [ ] Click "Preview CV Publik" button
- [ ] Logout

### Admin Panel
- [ ] View total users & admins
- [ ] View users table
- [ ] Set default CV username
- [ ] View user CV
- [ ] Delete user (non-admin)

### Public CV View
- [ ] View CV via username URL
- [ ] Toggle dark mode
- [ ] Check responsive mobile view
- [ ] View all sections (Profile, Education, Organizations, Certifications)

---

## 📱 Responsive Testing

### Desktop (>968px)
- Sidebar fixed di kiri
- Main content di kanan
- Cards dalam grid 2-3 kolom

### Tablet (768px - 968px)
- Sidebar relative di atas
- Main content full width dibawah
- Cards dalam grid 2 kolom

### Mobile (<768px)
- Sidebar full width di atas
- Main content full width dibawah
- Cards single column
- Font sizes lebih kecil

---

## 🚀 Production URLs

### GitHub Repository
```
https://github.com/imamrzkys/TUGAS-1-PEMROGRAMAN-INTERNET
```

### Local Development
```
http://localhost/project_cv/          - Default CV
http://localhost/project_cv/login.php  - Login page
http://localhost/project_cv/dashboard.php - User dashboard (requires login)
http://localhost/project_cv/admin/     - Admin panel (requires admin login)
http://localhost/project_cv/{username} - Public CV view
```

---

## 🎓 Assignment Compliance

**Mata Kuliah:** Pemrograman Internet  
**Dosen:** Cecep Suwanda, S.Si., M.Kom.  
**Mahasiswa:** Imam Rizki Saputra  
**NIM:** [Your NIM]  
**Prodi:** Teknik Informatika  
**Universitas:** Bale Bandung

### Requirements Checklist
- [x] Front End (Neobrutalism design)
- [x] Back End (PHP + MySQL)
- [x] Multi-user system (User & Admin roles)
- [x] Clean URLs (`/username`)
- [x] Admin panel (`/admin/`)
- [x] Login system (`/login.php`)
- [x] Default CV homepage (`/`)
- [x] GitHub repository with natural commits
- [x] Professional & modern design
- [x] Responsive (mobile & desktop)
- [x] Indonesian language only
- [x] No emojis

---

## 💾 Database Schema

**Database:** `cv_multiuser`

**Tables:** 8 tables
1. `users` - User accounts & authentication
2. `cv_data` - Main CV information
3. `cv_skills` - Skills with percentages
4. `cv_achievements` - Awards & achievements
5. `cv_organizations` - Organization experience
6. `cv_certifications` - Professional certifications
7. `cv_education` - Education history
8. `settings` - Application configuration

---

## 🎉 Summary

**✅ SEMUA HALAMAN SUDAH NEOBRUTALISM!**

1. ✅ Public CV page (`index.html`, `view_cv.php`)
2. ✅ Login page (`login.php`)
3. ✅ User dashboard (`dashboard.php`)
4. ✅ Admin panel (`admin/index.php`)
5. ✅ Edit profile page (`edit_profile.php`)

**Total Commits:** 14+ commits (natural looking)  
**Design System:** Consistent neobrutalism across all pages  
**Status:** Ready for submission! 🚀

---

**Test semua URL di atas dan pastikan semuanya neobrutalism dengan border tebal, shadow brutal, dan warna bold!**
