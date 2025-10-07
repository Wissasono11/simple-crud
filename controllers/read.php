<?php
/**
 * Controller untuk READ (Baca Data Mahasiswa)
 * Menangani proses pembacaan dan pencarian data mahasiswa
 */

require_once __DIR__ . '/../config.php';

class MahasiswaReader {
    
    /**
     * Mendapatkan semua data mahasiswa
     * @return array Data mahasiswa
     */
    public function getAllData() {
        return bacaData();
    }
    
    /**
     * Mendapatkan data mahasiswa berdasarkan ID
     * @param string $id ID mahasiswa
     * @return array|null Data mahasiswa atau null jika tidak ditemukan
     */
    public function getById($id) {
        $data = $this->getAllData();
        
        foreach ($data as $mahasiswa) {
            if ($mahasiswa['id'] === $id) {
                return $mahasiswa;
            }
        }
        
        return null;
    }
    
    /**
     * Mencari data mahasiswa berdasarkan keyword
     * @param string $keyword Kata kunci pencarian
     * @return array Data mahasiswa yang sesuai dengan pencarian
     */
    public function search($keyword = '') {
        $data = $this->getAllData();
        
        // Jika tidak ada keyword, return semua data
        if (empty(trim($keyword))) {
            return $data;
        }
        
        $keyword = strtolower(trim($keyword));
        
        return array_filter($data, function($mahasiswa) use ($keyword) {
            return (
                strpos(strtolower($mahasiswa['nama']), $keyword) !== false ||
                strpos(strtolower($mahasiswa['nim']), $keyword) !== false ||
                strpos(strtolower($mahasiswa['alamat']), $keyword) !== false
            );
        });
    }
    
    /**
     * Mendapatkan statistik data mahasiswa
     * @return array Statistik data
     */
    public function getStatistics() {
        $data = $this->getAllData();
        
        return [
            'total' => count($data),
            'latest_id' => !empty($data) ? $data[count($data) - 1]['id'] : null,
            'oldest_entry' => !empty($data) ? min(array_column($data, 'created_at')) : null,
            'newest_entry' => !empty($data) ? max(array_column($data, 'created_at')) : null
        ];
    }
    
    /**
     * Mendapatkan data dengan pagination
     * @param int $page Halaman
     * @param int $perPage Jumlah data per halaman
     * @return array Data dengan informasi pagination
     */
    public function getPaginated($page = 1, $perPage = 10) {
        $data = $this->getAllData();
        $total = count($data);
        
        $offset = ($page - 1) * $perPage;
        $paginatedData = array_slice($data, $offset, $perPage);
        
        return [
            'data' => $paginatedData,
            'pagination' => [
                'current_page' => $page,
                'per_page' => $perPage,
                'total' => $total,
                'total_pages' => ceil($total / $perPage),
                'has_next' => $page < ceil($total / $perPage),
                'has_prev' => $page > 1
            ]
        ];
    }
    
    /**
     * Sortir data berdasarkan field tertentu
     * @param string $field Field untuk sorting (nama, nim, tanggal_lahir)
     * @param string $direction Arah sorting (asc, desc)
     * @return array Data yang sudah disortir
     */
    public function getSorted($field = 'nama', $direction = 'asc') {
        $data = $this->getAllData();
        
        $allowedFields = ['nama', 'nim', 'tanggal_lahir', 'alamat', 'created_at'];
        if (!in_array($field, $allowedFields)) {
            $field = 'nama';
        }
        
        usort($data, function($a, $b) use ($field, $direction) {
            $valueA = $a[$field] ?? '';
            $valueB = $b[$field] ?? '';
            
            if ($direction === 'desc') {
                return strcmp($valueB, $valueA);
            }
            
            return strcmp($valueA, $valueB);
        });
        
        return $data;
    }
}

// Jika file ini diakses langsung (untuk testing)
if (basename($_SERVER['PHP_SELF']) === 'read.php') {
    header('Content-Type: application/json');
    
    $reader = new MahasiswaReader();
    $action = $_GET['action'] ?? 'all';
    
    switch ($action) {
        case 'search':
            $keyword = $_GET['keyword'] ?? '';
            echo json_encode($reader->search($keyword));
            break;
            
        case 'get':
            $id = $_GET['id'] ?? '';
            echo json_encode($reader->getById($id));
            break;
            
        case 'stats':
            echo json_encode($reader->getStatistics());
            break;
            
        case 'paginated':
            $page = intval($_GET['page'] ?? 1);
            $perPage = intval($_GET['per_page'] ?? 10);
            echo json_encode($reader->getPaginated($page, $perPage));
            break;
            
        case 'sorted':
            $field = $_GET['field'] ?? 'nama';
            $direction = $_GET['direction'] ?? 'asc';
            echo json_encode($reader->getSorted($field, $direction));
            break;
            
        default:
            echo json_encode($reader->getAllData());
            break;
    }
}
?>