<?php
/**
 * Konfigurasi aplikasi CRUD Mahasiswa
 * File ini berisi konfigurasi umum dan fungsi helper
 */

// Konfigurasi file data
define('DATA_FILE', __DIR__ . '/data/mahasiswa.json');

// Base URL untuk redirect
define('BASE_URL', '/');

/**
 * Fungsi untuk membaca data dari file JSON
 * @return array Data mahasiswa
 */
function bacaData() {
    if (!file_exists(DATA_FILE)) {
        // Buat direktori jika belum ada
        $dir = dirname(DATA_FILE);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }
        // Buat file kosong jika belum ada
        file_put_contents(DATA_FILE, '[]');
        return [];
    }
    
    $data = file_get_contents(DATA_FILE);
    $decoded = json_decode($data, true);
    
    return is_array($decoded) ? $decoded : [];
}

/**
 * Fungsi untuk menyimpan data ke file JSON
 * @param array $data Data mahasiswa yang akan disimpan
 * @return bool True jika berhasil, false jika gagal
 */
function simpanData($data) {
    // Pastikan direktori ada
    $dir = dirname(DATA_FILE);
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents(DATA_FILE, $json) !== false;
}

/**
 * Fungsi untuk generate ID unik
 * @return string ID unik
 */
function generateId() {
    return uniqid('mhs_', true);
}

/**
 * Fungsi untuk validasi data mahasiswa
 * @param array $data Data yang akan divalidasi
 * @return array Error messages (kosong jika valid)
 */
function validateMahasiswa($data) {
    $errors = [];
    
    // Validasi nama
    if (empty(trim($data['nama'] ?? ''))) {
        $errors[] = 'Nama harus diisi';
    } elseif (strlen(trim($data['nama'])) < 2) {
        $errors[] = 'Nama minimal 2 karakter';
    }
    
    // Validasi NIM
    if (empty(trim($data['nim'] ?? ''))) {
        $errors[] = 'NIM harus diisi';
    } elseif (!preg_match('/^\d{8,15}$/', trim($data['nim']))) {
        $errors[] = 'NIM harus berupa angka 8-15 digit';
    }
    
    // Validasi tanggal lahir
    if (empty($data['tanggal_lahir'] ?? '')) {
        $errors[] = 'Tanggal lahir harus diisi';
    } elseif (!strtotime($data['tanggal_lahir'])) {
        $errors[] = 'Format tanggal lahir tidak valid';
    }
    
    // Validasi alamat
    if (empty(trim($data['alamat'] ?? ''))) {
        $errors[] = 'Alamat harus diisi';
    } elseif (strlen(trim($data['alamat'])) < 5) {
        $errors[] = 'Alamat minimal 5 karakter';
    }
    
    return $errors;
}

/**
 * Fungsi untuk cek duplikasi NIM
 * @param string $nim NIM yang akan dicek
 * @param string $excludeId ID yang dikecualikan (untuk update)
 * @return bool True jika duplikat, false jika tidak
 */
function isNimExists($nim, $excludeId = null) {
    $data = bacaData();
    
    foreach ($data as $mhs) {
        if ($mhs['nim'] === $nim && $mhs['id'] !== $excludeId) {
            return true;
        }
    }
    
    return false;
}

/**
 * Fungsi untuk redirect dengan pesan
 * @param string $url URL tujuan
 * @param string $type Tipe pesan (success/error)
 * @param string $message Pesan
 */
function redirectWithMessage($url, $type = 'success', $message = '') {
    // Jika URL tidak dimulai dengan http atau /, tambahkan ../
    if (!preg_match('/^(https?:\/\/|\/)/i', $url)) {
        $url = '../' . $url;
    }
    
    $separator = strpos($url, '?') !== false ? '&' : '?';
    header("Location: {$url}{$separator}{$type}=" . urlencode($message));
    exit;
}

/**
 * Fungsi untuk sanitize input
 * @param string $input Input yang akan disanitize
 * @return string Input yang sudah dibersihkan
 */
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>