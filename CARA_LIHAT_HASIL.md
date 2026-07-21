# Cara Melihat Hasil Desain Neobrutalism

## Jika Browser Masih Menampilkan Desain Lama

### Cara 1: Hard Refresh (RECOMMENDED)
Tekan salah satu kombinasi tombol ini:
- **Windows**: `Ctrl + Shift + R` atau `Ctrl + F5`
- **Mac**: `Cmd + Shift + R`

### Cara 2: Clear Cache via Developer Tools
1. Tekan `F12` untuk buka Developer Tools
2. Klik kanan pada tombol refresh (⟳)
3. Pilih **"Empty Cache and Hard Reload"**

### Cara 3: Clear Browser Cache Manual
**Chrome**:
1. Tekan `Ctrl + Shift + Delete`
2. Pilih "Cached images and files"
3. Klik "Clear data"
4. Refresh halaman

**Firefox**:
1. Tekan `Ctrl + Shift + Delete`
2. Pilih "Cache"
3. Klik "Clear Now"
4. Refresh halaman

### Cara 4: Private/Incognito Mode
1. Tekan `Ctrl + Shift + N` (Chrome) atau `Ctrl + Shift + P` (Firefox)
2. Buka `http://localhost/project_cv/`

### Cara 5: Test Page
Buka halaman test yang pasti fresh:
```
http://localhost/project_cv/test.html
```

---

## Karakteristik Desain Neobrutalism Yang Harus Terlihat

### 1. Warna Bold
- Background kuning emas (#FFD700) pada sidebar
- Aksen merah (#FF6B6B), cyan (#4ECDC4), ungu (#A78BFA)
- Border hitam tebal di semua elemen

### 2. Borders Tebal
- Semua card punya border 3px solid hitam
- Tidak ada rounded corners (semua kotak)

### 3. Brutal Shadows
- Shadow offset 8px x 8px (bukan blur)
- Shadow berubah jadi 12px x 12px saat hover
- Warna shadow: hitam solid

### 4. Typography Bold
- Font: Space Grotesk (bukan Playfair Display)
- Judul besar uppercase (48px)
- Font weight 800-900
- Letter-spacing negatif (-2px)

### 5. Animasi
- Avatar bounce up and down
- Theme toggle shake/wiggle
- Progress bars dengan striped pattern bergerak
- Cards translate saat hover
- Achievement cards dengan rotation quirky

### 6. Cards
- Background putih dengan border hitam tebal
- Shadow brutal 8px 8px
- Hover: translate(-4px, -4px) + shadow lebih besar

---

## Jika Masih Tidak Berubah

### Check 1: Verifikasi File Ter-Copy
```bash
# Check file size
dir "C:\xampp\htdocs\project_cv\style.css"
# Harus 17,208 bytes
```

### Check 2: Copy Manual
```bash
# Copy ulang dari source
xcopy "c:\Users\X395\KULIAH SEM 6\PEMROGRAMAN WEB\TUGAS\TUGAS 1\*.*" "C:\xampp\htdocs\project_cv\" /Y /E /H
```

### Check 3: Restart Apache
1. Buka XAMPP Control Panel
2. Klik "Stop" pada Apache
3. Tunggu 2 detik
4. Klik "Start" pada Apache
5. Refresh browser dengan Ctrl+Shift+R

---

## Screenshot Yang Benar

Jika desain sudah benar, Anda akan melihat:

### Sidebar
- Background kuning emas terang
- Avatar dengan border hitam tebal 4px
- Avatar bounce animation
- Contact cards putih dengan border hitam
- Skills bars dengan striped animation

### Main Content
- Profile card putih dengan border hitam dan shadow 8px
- Badge kuning dengan border hitam
- Education card merah dengan pattern diagonal
- Organization cards dengan border colored di atas
- Footer hitam dengan stripe pattern colorful di atas

### Interaksi
- Hover pada card: card translate dan shadow membesar
- Hover pada badge: translate dengan shadow effect
- Progress bars: ada pattern garis diagonal bergerak
- Avatar: bounce terus menerus

---

## Test URL

1. **Main Page**: `http://localhost/project_cv/`
2. **Test Page**: `http://localhost/project_cv/test.html`
3. **Clear Cache**: `http://localhost/project_cv/clear_cache.html`

---

Jika sudah mengikuti semua cara di atas dan masih belum berubah, kemungkinan:
1. Browser cache sangat persistent → Gunakan Incognito mode
2. File belum ter-copy → Copy manual dengan xcopy
3. Apache perlu restart → Restart via XAMPP

**Paling mudah: Buka di Incognito/Private mode!**
