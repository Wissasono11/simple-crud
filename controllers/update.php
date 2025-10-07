<?php
/**
 * Controller untuk UPDATE (Update Data Mahasiswa)
 * Menangani proses pembaruan data mahasiswa
 */

require_once __DIR__ . '/../config.php';

// Cek apakah request method adalah POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirectWithMessage('index.php', 'error', 'Metode request tidak valid');
}

try {
    // Ambil ID dari parameter GET
    $id = $_GET['id'] ?? '';
    
    if (empty($id)) {
        redirectWithMessage('index.php', 'error', 'ID mahasiswa tidak valid');
    }
    
    // Ambil dan bersihkan data input
    $inputData = [
        'nama' => sanitizeInput($_POST['nama'] ?? ''),
        'nim' => sanitizeInput($_POST['nim'] ?? ''),
        'tanggal_lahir' => sanitizeInput($_POST['tanggal_lahir'] ?? ''),
        'alamat' => sanitizeInput($_POST['alamat'] ?? '')
    ];
    
    // Validasi data
    $errors = validateMahasiswa($inputData);
    
    // Cek duplikasi NIM (kecuali untuk data yang sedang diedit)
    if (empty($errors) && isNimExists($inputData['nim'], $id)) {
        $errors[] = 'NIM sudah terdaftar';
    }
    
    // Jika ada error, redirect ke halaman edit dengan error
    if (!empty($errors)) {
        $errorMessage = implode(', ', $errors);
        redirectWithMessage("edit.php?id={$id}", 'error', $errorMessage);
    }
    
    // Baca data yang sudah ada
    $dataArray = bacaData();
    $found = false;
    $oldData = null;
    
    // Cari dan update data
    foreach ($dataArray as $key => $mahasiswa) {
        if ($mahasiswa['id'] === $id) {
            // Simpan data lama untuk log
            $oldData = $mahasiswa;
            
            // Update data
            $dataArray[$key] = [
                'id' => $id,
                'nama' => $inputData['nama'],
                'nim' => $inputData['nim'],
                'tanggal_lahir' => $inputData['tanggal_lahir'],
                'alamat' => $inputData['alamat'],
                'created_at' => $mahasiswa['created_at'] ?? date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $found = true;
            break;
        }
    }
    
    // Jika data tidak ditemukan
    if (!$found) {
        redirectWithMessage('index.php', 'error', 'Data mahasiswa tidak ditemukan');
    }
    
    // Simpan data
    if (simpanData($dataArray)) {
        // Log perubahan (opsional)
        logUpdate($id, $oldData, $dataArray[array_search($id, array_column($dataArray, 'id'))]);
        
        // Berhasil - redirect ke index dengan pesan sukses
        $url = '../index.php?success=data_updated&nama=' . urlencode($inputData['nama']);
        header("Location: {$url}");
        exit;
    } else {
        // Gagal simpan
        $url = "../edit.php?id={$id}&error=save_failed";
        header("Location: {$url}");
        exit;
    }
    
} catch (Exception $e) {
    // Error handling
    error_log("Error in update.php: " . $e->getMessage());
    
    $id = $_GET['id'] ?? '';
    $redirectUrl = !empty($id) ? "edit.php?id={$id}" : 'index.php';
    
    redirectWithMessage($redirectUrl, 'error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
}

/**
 * Fungsi untuk log perubahan data (opsional)
 * @param string $id ID mahasiswa
 * @param array $oldData Data lama
 * @param array $newData Data baru
 */
function logUpdate($id, $oldData, $newData) {
    $logFile = __DIR__ . '/../logs/update.log';
    $logDir = dirname($logFile);
    
    // Buat direktori log jika belum ada
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }
    
    $changes = [];
    foreach ($newData as $key => $value) {
        if (isset($oldData[$key]) && $oldData[$key] !== $value) {
            $changes[] = "{$key}: '{$oldData[$key]}' -> '{$value}'";
        }
    }
    
    if (!empty($changes)) {
        $logEntry = sprintf(
            "[%s] ID: %s | Changes: %s\n",
            date('Y-m-d H:i:s'),
            $id,
            implode(', ', $changes)
        );
        
        file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
    }
}
?>