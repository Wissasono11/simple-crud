# Simple CRUD - Sistem Manajemen Data Mahasiswa

Aplikasi web sederhana untuk mengelola data mahasiswa menggunakan PHP native dengan penyimpanan data JSON. Aplikasi ini memiliki fitur CRUD (Create, Read, Update, Delete) lengkap dengan antarmuka yang responsif dan modern.

## Fitur Utama

- ✅ **CRUD Operations**: Tambah, lihat, edit, dan hapus data mahasiswa
- 🔍 **Live Search**: Pencarian real-time berdasarkan nama, NIM, atau alamat
- 📱 **Responsive Design**: Tampilan yang optimal di desktop dan mobile
- 🔔 **Toast Notifications**: Notifikasi modern untuk feedback operasi
- 📊 **Clean UI**: Antarmuka yang bersih dengan Tailwind CSS
- 📁 **Modular Structure**: Kode terorganisir dalam struktur MVC-like
- 🎨 **Modern Sidebar**: Navigasi sidebar yang dapat di-toggle

## Teknologi yang Digunakan

- **Backend**: PHP 8.0+
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **CSS Framework**: Tailwind CSS
- **Data Storage**: JSON File
- **Server**: PHP Built-in Development Server

## Struktur Proyek

```
simple-crud/
├── assets/
│   └── img/
│       └── profile.png          # Gambar profil default
├── controllers/
│   ├── create.php               # Controller untuk menambah data
│   ├── read.php                 # Controller untuk membaca data
│   ├── update.php               # Controller untuk mengupdate data
│   └── delete.php               # Controller untuk menghapus data
├── data/
│   └── mahasiswa.json           # File penyimpanan data
├── layout/
│   ├── header.php               # Layout header
│   ├── sidebar.php              # Layout sidebar
│   └── footer.php               # Layout footer
├── logs/
│   ├── deletion.log             # Log penghapusan data
│   └── update.log               # Log update data
├── config.php                   # Konfigurasi dan fungsi helper
├── index.php                    # Halaman utama (daftar mahasiswa)
├── tambah.php                   # Form tambah mahasiswa
├── edit.php                     # Form edit mahasiswa
├── functions.php                # Fungsi-fungsi utilitas
└── README.md                    # Dokumentasi proyek
```

## Persyaratan Sistem

- **PHP**: Versi 8.0 atau lebih tinggi
- **Web Browser**: Chrome, Firefox, Safari, atau Edge (versi terbaru)
- **Operating System**: Windows, macOS, atau Linux

## Cara Menjalankan Proyek di Lokal

### Metode 1: Menggunakan PHP Built-in Server (Recommended)

1. **Clone atau Download Proyek**
   ```bash
   # Jika menggunakan git
   git clone <repository-url>
   cd simple-crud
   
   # Atau download dan ekstrak ke folder lokal
   ```

2. **Pastikan PHP Terinstall**
   ```bash
   php --version
   ```
   Jika belum terinstall, download PHP dari [php.net](https://php.net/downloads.php)

3. **Navigasi ke Folder Proyek**
   ```bash
   cd path/to/simple-crud
   ```

4. **Jalankan PHP Server**
   ```bash
   php -S localhost:8000
   ```

5. **Akses Aplikasi**
   Buka browser dan kunjungi: `http://localhost:8000`

### Metode 2: Menggunakan XAMPP/WAMP/MAMP

1. **Install XAMPP/WAMP/MAMP**
   - Download dari website resmi sesuai OS Anda
   - Install dan jalankan Apache

2. **Copy Proyek ke Directory Web**
   - **XAMPP**: Copy ke `C:/xampp/htdocs/simple-crud/`
   - **WAMP**: Copy ke `C:/wamp64/www/simple-crud/`
   - **MAMP**: Copy ke `/Applications/MAMP/htdocs/simple-crud/`

3. **Akses Aplikasi**
   Buka browser dan kunjungi: `http://localhost/simple-crud/`

### Metode 3: Menggunakan Laragon (Windows)

1. **Install Laragon**
   Download dari [laragon.org](https://laragon.org/download/)

2. **Copy Proyek**
   Copy folder proyek ke `C:/laragon/www/simple-crud/`

3. **Start Laragon**
   Klik "Start All" di Laragon

4. **Akses Aplikasi**
   Buka browser dan kunjungi: `http://simple-crud.test/` atau `http://localhost/simple-crud/`

## Konfigurasi Awal

### 1. Permissions (Linux/macOS)
```bash
# Berikan permission write ke folder data dan logs
chmod 755 data/
chmod 755 logs/
chmod 644 data/mahasiswa.json
chmod 644 logs/*.log
```

### 2. Cek File JSON
Pastikan file `data/mahasiswa.json` dapat dibaca dan ditulis. Jika file kosong atau tidak ada, aplikasi akan membuat struktur data baru secara otomatis.

### 3. Test Koneksi
1. Buka `http://localhost:8000` (atau sesuai metode yang dipilih)
2. Jika muncul halaman utama dengan sidebar, aplikasi berhasil berjalan
3. Coba tambah data mahasiswa untuk memastikan fungsi CRUD bekerja

## Penggunaan Aplikasi

### Menambah Data Mahasiswa
1. Klik tombol "**+ Tambah Data**" di halaman utama
2. Isi form dengan data mahasiswa:
   - **Nama**: Nama lengkap mahasiswa
   - **NIM**: Nomor Induk Mahasiswa (harus unik)
   - **Tanggal Lahir**: Format YYYY-MM-DD
   - **Alamat**: Alamat lengkap mahasiswa
3. Klik "**Simpan**"

### Mencari Data
- Gunakan kolom pencarian di header untuk mencari berdasarkan nama, NIM, atau alamat
- Pencarian bekerja secara real-time tanpa perlu menekan tombol

### Mengedit Data
1. Klik tombol **Edit** (ikon pensil) pada baris data yang ingin diubah
2. Ubah data sesuai kebutuhan
3. Klik "**Update**"

### Menghapus Data
1. Klik tombol **Hapus** (ikon tempat sampah) pada baris data
2. Konfirmasi penghapusan pada dialog yang muncul
3. Data akan dihapus dan muncul notifikasi

### Keyboard Shortcuts
- **Ctrl/Cmd + K**: Fokus ke kolom pencarian
- **Escape**: Bersihkan pencarian (saat fokus di kolom pencarian)

## Troubleshooting

### Problem: "Permission Denied" saat menyimpan data
**Solusi**:
```bash
# Linux/macOS
chmod 755 data/ logs/
chmod 644 data/mahasiswa.json logs/*.log

# Windows: Klik kanan folder → Properties → Security → Edit → Full Control
```

### Problem: "Port 8000 already in use"
**Solusi**:
```bash
# Gunakan port lain
php -S localhost:8080

# Atau kill process yang menggunakan port 8000
# Windows
netstat -ano | findstr :8000
taskkill /PID <PID_NUMBER> /F

# Linux/macOS
lsof -ti:8000 | xargs kill
```

### Problem: Halaman tidak load dengan benar
**Solusi**:
1. Pastikan PHP versi 8.0+
2. Cek error log: `php -S localhost:8000 -t . 2>&1`
3. Pastikan semua file ada dan tidak corrupt
4. Clear browser cache

### Problem: Data tidak tersimpan
**Solusi**:
1. Cek permission folder `data/` dan file `mahasiswa.json`
2. Pastikan disk space cukup
3. Cek error log PHP untuk pesan error detail

## Kontribusi

Jika ingin berkontribusi pada proyek ini:

1. Fork repository
2. Buat branch untuk fitur baru (`git checkout -b fitur-baru`)
3. Commit perubahan (`git commit -am 'Tambah fitur baru'`)
4. Push ke branch (`git push origin fitur-baru`)
5. Buat Pull Request

## Lisensi

Proyek ini menggunakan lisensi MIT. Silakan gunakan dan modifikasi sesuai kebutuhan.

## Changelog

### v1.0.0 (Current)
- ✅ Implementasi CRUD operations lengkap
- ✅ Toast notification system
- ✅ Responsive design dengan Tailwind CSS
- ✅ Live search functionality
- ✅ Modular controller structure
- ✅ Logging system untuk audit trail
- ✅ Modern sidebar navigation

## Kontak

Jika ada pertanyaan atau saran, silakan buat issue di repository atau hubungi developer.

---

**Happy Coding! 🚀**