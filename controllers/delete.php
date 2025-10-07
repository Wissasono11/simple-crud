<?php
/**
 * Controller untuk DELETE (Hapus Data Mahasiswa)
 * Menangani proses penghapusan data mahasiswa
 */

require_once __DIR__ . '/../config.php';

// Cek apakah request method adalah GET (untuk single delete) atau POST (untuk batch delete)
if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'])) {
    redirectWithMessage('index.php', 'error', 'Metode request tidak valid');
}

try {
    // Handle batch delete (POST request)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        handleBatchDelete();
    } else {
        // Handle single delete (GET request)
        handleSingleDelete();
    }
    
} catch (Exception $e) {
    // Error handling
    error_log("Error in delete.php: " . $e->getMessage());
    redirectWithMessage('index.php', 'error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
}

/**
 * Menangani penghapusan data tunggal
 */
function handleSingleDelete() {
    // Ambil ID dan nama dari parameter GET
    $id = $_GET['id'] ?? '';
    $nama = $_GET['nama'] ?? '';
    
    if (empty($id)) {
        redirectWithMessage('index.php', 'error', 'ID mahasiswa tidak valid');
    }
    
    // Baca data yang sudah ada
    $dataArray = bacaData();
    $initialCount = count($dataArray);
    $deletedData = null;
    
    // Cari data yang akan dihapus untuk log
    foreach ($dataArray as $mahasiswa) {
        if ($mahasiswa['id'] === $id) {
            $deletedData = $mahasiswa;
            break;
        }
    }
    
    // Filter data - hapus data dengan ID yang sesuai
    $filteredData = array_filter($dataArray, function($mahasiswa) use ($id) {
        return $mahasiswa['id'] !== $id;
    });
    
    // Cek apakah ada data yang terhapus
    if (count($filteredData) < $initialCount) {
        // Re-index array
        $filteredData = array_values($filteredData);
        
        // Simpan data
        if (simpanData($filteredData)) {
            // Log penghapusan
            if ($deletedData) {
                logDeletion($deletedData);
            }
            
            // Berhasil - redirect dengan pesan sukses
            $namaDisplay = $deletedData['nama'] ?? $nama ?? 'Unknown';
            $url = '../index.php?success=data_deleted&nama=' . urlencode($namaDisplay);
            header("Location: {$url}");
            exit;
        } else {
            // Gagal simpan
            $url = '../index.php?error=delete_failed';
            header("Location: {$url}");
            exit;
        }
    } else {
        // Data tidak ditemukan
        $url = '../index.php?error=data_not_found';
        header("Location: {$url}");
        exit;
    }
}

/**
 * Menangani penghapusan data batch (multiple delete)
 */
function handleBatchDelete() {
    $ids = $_POST['ids'] ?? [];
    
    if (empty($ids) || !is_array($ids)) {
        redirectWithMessage('index.php', 'error', 'Tidak ada data yang dipilih untuk dihapus');
    }
    
    // Baca data yang sudah ada
    $dataArray = bacaData();
    $initialCount = count($dataArray);
    $deletedData = [];
    
    // Collect data yang akan dihapus untuk log
    foreach ($dataArray as $mahasiswa) {
        if (in_array($mahasiswa['id'], $ids)) {
            $deletedData[] = $mahasiswa;
        }
    }
    
    // Filter data - hapus data dengan ID yang ada di array ids
    $filteredData = array_filter($dataArray, function($mahasiswa) use ($ids) {
        return !in_array($mahasiswa['id'], $ids);
    });
    
    $deletedCount = $initialCount - count($filteredData);
    
    if ($deletedCount > 0) {
        // Re-index array
        $filteredData = array_values($filteredData);
        
        // Simpan data
        if (simpanData($filteredData)) {
            // Log penghapusan batch
            foreach ($deletedData as $data) {
                logDeletion($data);
            }
            
            // Berhasil - redirect dengan pesan sukses
            redirectWithMessage('index.php', 'success', "{$deletedCount} data mahasiswa berhasil dihapus");
        } else {
            // Gagal simpan
            redirectWithMessage('index.php', 'error', 'Gagal menghapus data. Silakan coba lagi.');
        }
    } else {
        // Data tidak ditemukan
        redirectWithMessage('index.php', 'error', 'Data yang dipilih tidak ditemukan');
    }
}

/**
 * Fungsi untuk log penghapusan data
 * @param array $data Data yang dihapus
 */
function logDeletion($data) {
    $logFile = __DIR__ . '/../logs/deletion.log';
    $logDir = dirname($logFile);
    
    // Buat direktori log jika belum ada
    if (!is_dir($logDir)) {
        mkdir($logDir, 0777, true);
    }
    
    $logEntry = sprintf(
        "[%s] DELETED - ID: %s | Nama: %s | NIM: %s | Tanggal Lahir: %s | Alamat: %s\n",
        date('Y-m-d H:i:s'),
        $data['id'] ?? 'Unknown',
        $data['nama'] ?? 'Unknown',
        $data['nim'] ?? 'Unknown',
        $data['tanggal_lahir'] ?? 'Unknown',
        $data['alamat'] ?? 'Unknown'
    );
    
    file_put_contents($logFile, $logEntry, FILE_APPEND | LOCK_EX);
}

/**
 * Fungsi untuk soft delete (menandai sebagai dihapus tanpa menghapus fisik)
 * @param string $id ID mahasiswa
 * @return bool Berhasil atau tidak
 */
function softDelete($id) {
    $dataArray = bacaData();
    $updated = false;
    
    foreach ($dataArray as $key => $mahasiswa) {
        if ($mahasiswa['id'] === $id) {
            $dataArray[$key]['deleted_at'] = date('Y-m-d H:i:s');
            $dataArray[$key]['is_deleted'] = true;
            $updated = true;
            break;
        }
    }
    
    if ($updated) {
        return simpanData($dataArray);
    }
    
    return false;
}

/**
 * Fungsi untuk restore data yang di-soft delete
 * @param string $id ID mahasiswa
 * @return bool Berhasil atau tidak
 */
function restoreData($id) {
    $dataArray = bacaData();
    $updated = false;
    
    foreach ($dataArray as $key => $mahasiswa) {
        if ($mahasiswa['id'] === $id && ($mahasiswa['is_deleted'] ?? false)) {
            unset($dataArray[$key]['deleted_at']);
            $dataArray[$key]['is_deleted'] = false;
            $updated = true;
            break;
        }
    }
    
    if ($updated) {
        return simpanData($dataArray);
    }
    
    return false;
}
?>