<?php
/**
 * Controller untuk CREATE (Tambah Data Mahasiswa)
 * Menangani proses penambahan data mahasiswa baru
 */

require_once __DIR__ . '/../config.php';

// Cek apakah request method adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('index.php', 'error', 'Metode request tidak valid');
}

try {
    // Ambil dan bersihkan data input
    $inputData = [
        'nama' => sanitizeInput($_POST['nama'] ?? ''),
        'nim' => sanitizeInput($_POST['nim'] ?? ''),
        'tanggal_lahir' => sanitizeInput($_POST['tanggal_lahir'] ?? ''),
        'alamat' => sanitizeInput($_POST['alamat'] ?? '')
    ];
    
    // Validasi data
    $errors = validateMahasiswa($inputData);
    
    // Cek duplikasi NIM
    if (empty($errors) && isNimExists($inputData['nim'])) {
        $errors[] = 'NIM sudah terdaftar';
    }
    
    // Jika ada error, redirect ke halaman tambah dengan error
    if (!empty($errors)) {
        $errorMessage = implode(', ', $errors);
        redirectWithMessage('tambah.php', 'error', $errorMessage);
    }
    
    // Baca data yang sudah ada
    $dataArray = bacaData();
    
    // Buat data mahasiswa baru
    $newMahasiswa = [
        'id' => generateId(),
        'nama' => $inputData['nama'],
        'nim' => $inputData['nim'],
        'tanggal_lahir' => $inputData['tanggal_lahir'],
        'alamat' => $inputData['alamat'],
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    // Tambahkan ke array
    $dataArray[] = $newMahasiswa;
    
    // Simpan data
    if (simpanData($dataArray)) {
        // Berhasil - redirect ke index dengan pesan sukses
        $url = '../index.php?success=data_added&nama=' . urlencode($inputData['nama']);
        header("Location: {$url}");
        exit;
    } else {
        // Gagal simpan
        $url = '../tambah.php?error=save_failed';
        header("Location: {$url}");
        exit;
    }
    
} catch (Exception $e) {
    // Error handling
    error_log("Error in create.php: " . $e->getMessage());
    redirectWithMessage('tambah.php', 'error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
}
?>