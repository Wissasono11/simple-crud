# Simple CRUD - Sistem Manajemen Data Mahasiswa

![PHP Version](https://img.shields.io/badge/PHP-8.0+-blue.svg)
![License](https://img.shields.io/badge/License-MIT-green.svg)
![Status](https://img.shields.io/badge/Status-Active-success.svg)

Aplikasi web sederhana untuk mengelola data mahasiswa menggunakan PHP native dengan penyimpanan data JSON. Aplikasi ini memiliki fitur CRUD (Create, Read, Update, Delete) lengkap dengan antarmuka yang responsif dan modern.

## 🚀 Quick Start

```bash
# Clone repository
git clone https://github.com/Wissasono11/simple-crud.git
cd simple-crud

# Jalankan server PHP
php -S localhost:8000

# Buka browser
# http://localhost:8000
```

## ✨ Fitur Utama

| Fitur | Deskripsi |
|-------|-----------|
| 📝 **CRUD Operations** | Tambah, lihat, edit, dan hapus data mahasiswa |
| 🔍 **Live Search** | Pencarian real-time berdasarkan nama, NIM, atau alamat |
| 📱 **Responsive Design** | Tampilan optimal di desktop dan mobile |
| 🔔 **Toast Notifications** | Notifikasi modern untuk feedback operasi |
| 🎨 **Modern UI** | Antarmuka bersih dengan Tailwind CSS |
| 📁 **Modular Structure** | Kode terorganisir dalam struktur MVC-like |
| � **Smart Sidebar** | Navigasi sidebar yang dapat di-toggle |
| 📊 **Data Validation** | Validasi input dengan sanitasi keamanan |
| 📋 **Audit Logging** | Sistem log untuk tracking perubahan data |
| ⌨️ **Keyboard Shortcuts** | Shortcut untuk navigasi cepat |

## 🛠️ Tech Stack

| Layer | Technology | Version |
|-------|-----------|---------|
| **Backend** | PHP | 8.0+ |
| **Frontend** | HTML5, CSS3, JavaScript | ES6+ |
| **CSS Framework** | Tailwind CSS | 3.x |
| **Data Storage** | JSON File | - |
| **Server** | PHP Built-in Server | - |
| **Version Control** | Git | - |

## 📸 Screenshots

### Dashboard Utama
![Dashboard](https://via.placeholder.com/800x400/f3f4f6/374151?text=Dashboard+Mahasiswa)

### Form Tambah Data
![Form](https://via.placeholder.com/800x300/f3f4f6/374151?text=Form+Tambah+Data)

### Toast Notification
![Toast](https://via.placeholder.com/400x100/10b981/ffffff?text=Toast+Notification)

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

## 🚀 Instalasi & Setup

### Metode 1: PHP Built-in Server (⭐ Recommended)

```bash
# 1️⃣ Clone repository
git clone https://github.com/Wissasono11/simple-crud.git
cd simple-crud

# 2️⃣ Cek PHP version (minimal 8.0)
php --version

# 3️⃣ Jalankan server
php -S localhost:8000

# 4️⃣ Buka browser
# http://localhost:8000
```

> 💡 **Tips**: Pastikan port 8000 tidak digunakan aplikasi lain

### Metode 2: XAMPP/WAMP/MAMP

| Platform | Path | URL |
|----------|------|-----|
| **XAMPP** | `C:/xampp/htdocs/simple-crud/` | `http://localhost/simple-crud/` |
| **WAMP** | `C:/wamp64/www/simple-crud/` | `http://localhost/simple-crud/` |
| **MAMP** | `/Applications/MAMP/htdocs/simple-crud/` | `http://localhost/simple-crud/` |

### Metode 3: Laragon (Windows Only)

```bash
# 1. Download Laragon dari laragon.org
# 2. Copy ke C:/laragon/www/simple-crud/
# 3. Start Laragon → "Start All"
# 4. Akses: http://simple-crud.test/
```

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

## 📖 Panduan Penggunaan

### 📝 Operasi CRUD

| Aksi | Langkah | Shortcut |
|------|---------|----------|
| **Create** | Klik "**+ Tambah Data**" → Isi form → Simpan | - |
| **Read** | Data otomatis tampil di tabel utama | - |
| **Update** | Klik ✏️ Edit → Ubah data → Update | - |
| **Delete** | Klik 🗑️ Hapus → Konfirmasi | - |
| **Search** | Ketik di kolom pencarian (real-time) | `Ctrl+K` |

### ⌨️ Keyboard Shortcuts

| Shortcut | Fungsi |
|----------|--------|
| `Ctrl/Cmd + K` | Fokus ke kolom pencarian |
| `Escape` | Bersihkan pencarian |
| `Enter` | Submit form |

### 📋 Format Data

| Field | Format | Contoh |
|-------|--------|---------|
| **Nama** | Text (max 100 char) | `John Doe` |
| **NIM** | Alphanumeric (unique) | `21050001` |
| **Tanggal Lahir** | YYYY-MM-DD | `2000-05-15` |
| **Alamat** | Text (max 255 char) | `Jl. Sudirman No. 1` |

## 🔧 Troubleshooting

<details>
<summary><b>🚫 Permission Denied</b></summary>

```bash
# Linux/macOS
chmod 755 data/ logs/
chmod 644 data/mahasiswa.json logs/*.log

# Windows: Properties → Security → Full Control
```
</details>

<details>
<summary><b>🔌 Port Already in Use</b></summary>

```bash
# Ganti port
php -S localhost:8080

# Kill process (Windows)
netstat -ano | findstr :8000
taskkill /PID <PID> /F

# Kill process (Linux/macOS)
lsof -ti:8000 | xargs kill
```
</details>

<details>
<summary><b>📄 Page Not Loading</b></summary>

1. ✅ Cek PHP version: `php --version`
2. 🔍 Cek error log: `php -S localhost:8000 -t . 2>&1`
3. 🧹 Clear browser cache
4. 📁 Pastikan semua file lengkap
</details>

<details>
<summary><b>💾 Data Not Saving</b></summary>

1. 📁 Cek permissions folder `data/`
2. 💽 Pastikan disk space cukup
3. 📝 Cek error log PHP
4. 🔒 Pastikan file tidak read-only
</details>

## 🤝 Contributing

Kontribusi sangat diterima! Ikuti langkah berikut:

```bash
# 1. Fork repository
# 2. Clone fork Anda
git clone https://github.com/YOUR_USERNAME/simple-crud.git

# 3. Buat branch fitur
git checkout -b feature/fitur-baru

# 4. Commit perubahan
git commit -m "feat: tambah fitur baru"

# 5. Push ke branch
git push origin feature/fitur-baru

# 6. Buat Pull Request
```

### 📋 Contribution Guidelines
- Gunakan [Conventional Commits](https://conventionalcommits.org/)
- Tambahkan tests untuk fitur baru
- Update dokumentasi jika diperlukan
- Pastikan code style konsisten

## 📄 License

Proyek ini menggunakan [MIT License](LICENSE). Silakan gunakan dan modifikasi sesuai kebutuhan.

## 📈 Changelog

### v1.0.0 (2025-10-08)
- ✅ CRUD operations lengkap
- ✅ Toast notification system  
- ✅ Responsive design dengan Tailwind CSS
- ✅ Live search functionality
- ✅ Modular controller structure
- ✅ Logging system untuk audit trail
- ✅ Modern sidebar navigation
- ✅ Indonesian comments & documentation

## 📊 Stats

![GitHub stars](https://img.shields.io/github/stars/Wissasono11/simple-crud?style=social)
![GitHub forks](https://img.shields.io/github/forks/Wissasono11/simple-crud?style=social)
![GitHub issues](https://img.shields.io/github/issues/Wissasono11/simple-crud)

## 📞 Support

- 🐛 **Bug Reports**: [Create Issue](https://github.com/Wissasono11/simple-crud/issues)
- 💡 **Feature Requests**: [Create Issue](https://github.com/Wissasono11/simple-crud/issues)
- 📧 **Email**: [Contact Developer](mailto:developer@example.com)

---

<div align="center">

**Dibuat dengan ❤️ menggunakan PHP & Tailwind CSS**

[![GitHub](https://img.shields.io/badge/GitHub-Wissasono11-black?logo=github)](https://github.com/Wissasono11)

</div>