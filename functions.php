<?php

$file = 'data/mahasiswa.json';

function bacaData() {
    global $file;
    if (!file_exists($file)) {
        return [];
    }
    $data = file_get_contents($file);
    return json_decode($data, true);
}

function simpanData($data) {
    global $file;
    file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'tambah':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data_array = bacaData();
            $new_mhs = [
                'id' => uniqid(), // Membuat ID unik
                'nama' => $_POST['nama'],
                'nim' => $_POST['nim'],
                'tanggal_lahir' => $_POST['tanggal_lahir'],
                'alamat' => $_POST['alamat']
            ];
            $data_array[] = $new_mhs;
            simpanData($data_array);
            header('Location: index.php?success=data_added&nama=' . urlencode($_POST['nama']));
            exit;
        }
        break;

    case 'edit':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_GET['id'];
            $data_array = bacaData();
            $updated = false;
            foreach ($data_array as $key => $mhs) {
                if ($mhs['id'] == $id) {
                    $data_array[$key]['nama'] = $_POST['nama'];
                    $data_array[$key]['nim'] = $_POST['nim'];
                    $data_array[$key]['tanggal_lahir'] = $_POST['tanggal_lahir'];
                    $data_array[$key]['alamat'] = $_POST['alamat'];
                    $updated = true;
                    break;
                }
            }
            if ($updated) {
                simpanData($data_array);
                header('Location: index.php?success=data_updated&nama=' . urlencode($_POST['nama']));
            } else {
                header('Location: index.php?error=data_not_found');
            }
            exit;
        }
        break;

    case 'hapus':
        $id = $_GET['id'];
        $nama = $_GET['nama'] ?? '';
        $data_array = bacaData();
        $initial_count = count($data_array);
        
        // Filter data, buang data dengan ID yang sesuai
        $filtered_data = array_filter($data_array, function($mhs) use ($id) {
            return $mhs['id'] != $id;
        });
        
        if (count($filtered_data) < $initial_count) {
            // Data berhasil dihapus
            simpanData(array_values($filtered_data)); // array_values untuk re-index array
            header('Location: index.php?success=data_deleted&nama=' . urlencode($nama));
        } else {
            // Data tidak ditemukan
            header('Location: index.php?error=data_not_found');
        }
        exit;
}
?>