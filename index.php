<?php 
// Menyertakan file header dan controller untuk membaca data
include 'layout/header.php'; 
require_once 'controllers/read.php';

// Inisialisasi objek MahasiswaReader untuk operasi baca data
$reader = new MahasiswaReader();
// Mengambil parameter pencarian dari URL jika ada
$search = isset($_GET['search']) ? $_GET['search'] : '';
// Mengambil semua data mahasiswa dan data hasil pencarian
$all_data = $reader->getAllData();
$mahasiswa_data = $reader->search($search);
?>
<!-- Overlay sidebar untuk tampilan mobile -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

<?php include 'layout/sidebar.php'; ?>

<!-- Header utama aplikasi dengan menu dan pencarian -->
<header class="p-6 bg-white border-b border-gray-100 flex justify-between items-center">
    <div class="flex items-center space-x-4">

        <!-- Tombol toggle sidebar untuk desktop -->
        <button id="sidebarToggleDesktop" class="hidden lg:block p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M19 3H5C3.89543 3 3 3.89543 3 5V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19V5C21 3.89543 20.1046 3 19 3Z" stroke="#636566" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9 3V21" stroke="#636566" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div>
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Mahasiswa</h2>
            <p class="text-gray-600">Kelola data mahasiswa dengan mudah dan cepat.</p>
            <p class="text-sm text-gray-500 mt-1">
                Total: <?php echo count($all_data); ?> mahasiswa
                <?php if (!empty($search)): ?>
                    | Ditampilkan: <?php echo count($mahasiswa_data); ?> mahasiswa
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="flex items-center space-x-4">
        <!-- Form pencarian mahasiswa -->
        <form method="GET" class="relative">
            <div class="relative">
                <!-- Ikon pencarian -->
                <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <!-- Input field untuk pencarian -->
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari mahasiswa..." class="pl-10 pr-4 py-2 border border-gray-200 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64 transition-all duration-200">
            </div>
        </form>

        <!-- Avatar profil pengguna -->
        <div class="relative group">
            <img src="assets/img/profile.png" alt="Profile" class="w-10 h-10 rounded-full cursor-pointer transition-all duration-200 border-2 border-gray-100">
            </img>
        </div>
</header>

<!-- Konten utama aplikasi -->
<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
    <div class="bg-white p-8 rounded-lg shadow-md">
        <?php
        // Variabel untuk menyimpan notifikasi yang akan ditampilkan
        $notification = null;
        
        // Cek apakah ada notifikasi sukses dari operasi CRUD
        if (isset($_GET['success'])) {
            switch ($_GET['success']) {
                case 'data_added':
                    $nama = $_GET['nama'] ?? '';
                    $notification = [
                        'type' => 'success',
                        'title' => 'Berhasil!',
                        'message' => 'Data mahasiswa ' . htmlspecialchars($nama) . ' berhasil ditambahkan!'
                    ];
                    break;
                case 'data_updated':
                    $nama = $_GET['nama'] ?? '';
                    $notification = [
                        'type' => 'success', 
                        'title' => 'Berhasil!',
                        'message' => 'Data mahasiswa ' . htmlspecialchars($nama) . ' berhasil diperbarui!'
                    ];
                    break;
                case 'data_deleted':
                    $nama = $_GET['nama'] ?? '';
                    $notification = [
                        'type' => 'success',
                        'title' => 'Berhasil!', 
                        'message' => 'Data mahasiswa ' . htmlspecialchars($nama) . ' berhasil dihapus!'
                    ];
                    break;
            }
        }

        // Cek apakah ada notifikasi error dari operasi CRUD
        if (isset($_GET['error'])) {
            switch ($_GET['error']) {
                case 'data_not_found':
                    $notification = [
                        'type' => 'error',
                        'title' => 'Error!',
                        'message' => 'Data tidak ditemukan!'
                    ];
                    break;
                case 'delete_failed':
                    $notification = [
                        'type' => 'error',
                        'title' => 'Error!',
                        'message' => 'Gagal menghapus data!'
                    ];
                    break;
                case 'system_error':
                    $notification = [
                        'type' => 'error',
                        'title' => 'Error!',
                        'message' => 'Terjadi kesalahan sistem!'
                    ];
                    break;
                default:
                    $notification = [
                        'type' => 'error',
                        'title' => 'Error!',
                        'message' => 'Terjadi kesalahan!'
                    ];
            }
        }
        ?>
        
        <!-- Header halaman dengan judul dan tombol tambah data -->
        <div class="flex justify-between items-center mb-6">
            <div>
                <h3 class="text-xl font-semibold text-gray-700">Daftar Mahasiswa</h3>
                <?php if (!empty($search)): ?>
                    <!-- Tampilkan informasi hasil pencarian jika ada query pencarian -->
                    <p class="text-sm text-gray-500 mt-1">
                        Hasil pencarian untuk "<?php echo htmlspecialchars($search); ?>" - <?php echo count($mahasiswa_data); ?> data ditemukan
                        <a href="index.php" class="text-blue-600 hover:text-blue-800 ml-2">✕ Clear</a>
                    </p>
                <?php endif; ?>
            </div>
            <!-- Tombol untuk menambah data mahasiswa baru -->
            <a href="tambah.php" class="bg-[#0F172A] text-white font-bold py-2 px-4 rounded-full transition-colors duration-200">
                + Tambah Data
            </a>
        </div>

        <!-- Tabel data mahasiswa dengan responsive design -->
        <div class="overflow-x-auto shadow-sm rounded-lg border border-gray-200">
            <table class="w-full text-left">
                <!-- Header tabel dengan nama kolom -->
                <thead>
                    <tr class="text-xs text-gray-500 uppercase bg-gray-50 border-b border-gray-200">
                        <th class="px-6 py-4 font-semibold">Nama</th>
                        <th class="px-6 py-4 font-semibold">NIM</th>
                        <th class="px-6 py-4 font-semibold">Tanggal Lahir</th>
                        <th class="px-6 py-4 font-semibold">Alamat</th>
                        <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                    </tr>
                </thead>
                <!-- Body tabel untuk menampilkan data mahasiswa -->
                <tbody>
                    <?php if (!empty($mahasiswa_data)): ?>
                        <!-- Loop untuk menampilkan setiap data mahasiswa -->
                        <?php foreach ($mahasiswa_data as $mhs): ?>
                            <tr class="bg-white border-b border-gray-100 hover:bg-gray-50">
                                <!-- Kolom nama mahasiswa -->
                                <td class="px-6 py-4 font-medium text-gray-900"><?php echo htmlspecialchars($mhs['nama']); ?></td>
                                <!-- Kolom NIM mahasiswa -->
                                <td class="px-6 py-4"><?php echo htmlspecialchars($mhs['nim']); ?></td>
                                <!-- Kolom tanggal lahir mahasiswa -->
                                <td class="px-6 py-4"><?php echo htmlspecialchars($mhs['tanggal_lahir']); ?></td>
                                <!-- Kolom alamat mahasiswa -->
                                <td class="px-6 py-4"><?php echo htmlspecialchars($mhs['alamat']); ?></td>
                                <!-- Kolom aksi dengan tombol edit dan hapus -->
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center space-x-2">
                                        <!-- Tombol edit data mahasiswa -->
                                        <a href="edit.php?id=<?php echo $mhs['id']; ?>" 
                                           class="bg-blue-100 text-blue-700 hover:bg-blue-200 hover:text-blue-800 px-3 py-1.5 rounded-full text-sm font-medium transition-all duration-200 flex items-center space-x-1"
                                           title="Edit data <?php echo htmlspecialchars($mhs['nama']); ?>">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                        </a>
                                        <!-- Tombol hapus data mahasiswa dengan konfirmasi -->
                                        <a href="controllers/delete.php?id=<?php echo $mhs['id']; ?>&nama=<?php echo urlencode($mhs['nama']); ?>" 
                                           class="bg-red-100 text-red-700 hover:bg-red-200 hover:text-red-800 px-3 py-1.5 rounded-full text-sm font-medium flex items-center space-x-1" 
                                           data-confirm="Apakah Anda yakin ingin menghapus data <?php echo htmlspecialchars($mhs['nama']); ?>?"
                                           data-nama="<?php echo htmlspecialchars($mhs['nama']); ?>"
                                           title="Hapus data <?php echo htmlspecialchars($mhs['nama']); ?>">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <!-- Tampilan ketika tidak ada data yang ditemukan -->
                        <tr>
                            <td colspan="5" class="text-center py-12">
                                <div class="flex flex-col items-center space-y-3">
                                    <div class="text-center">
                                        <h3 class="text-gray-500 font-medium text-lg">
                                            <?php if (!empty($search)): ?>
                                                Tidak ada data yang sesuai
                                            <?php else: ?>
                                                Belum ada data mahasiswa
                                            <?php endif; ?>
                                        </h3>
                                        <p class="text-gray-400 text-sm mt-1">
                                            <?php if (!empty($search)): ?>
                                                Coba gunakan kata kunci lain untuk pencarian
                                            <?php else: ?>
                                                Mulai dengan menambahkan data mahasiswa baru
                                            <?php endif; ?>
                                        </p>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Container untuk notifikasi toast -->
<div id="toast-container" class="fixed top-5 right-5 z-[9999] space-y-3 max-w-sm w-full pointer-events-none">
    <!-- Toast notifications akan disisipkan di sini oleh JavaScript -->
</div>

<script>
    // Kode JavaScript untuk mengatur fungsi interaktif halaman
    document.addEventListener('DOMContentLoaded', function() {
        // Mendapatkan elemen-elemen DOM yang dibutuhkan
        const searchInput = document.querySelector('input[name="search"]');
        const tableRows = document.querySelectorAll('tbody tr');
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebarToggleDesktop = document.getElementById('sidebarToggleDesktop');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const mainContent = document.querySelector('.flex-1.flex.flex-col.overflow-hidden');

        // Variabel untuk mengatur status sidebar
        let sidebarOpen = true;
        let mobileMenuOpen = false;
        // Fungsi untuk toggle sidebar pada tampilan mobile
        function toggleMobileSidebar(e) {
            e.preventDefault();
            mobileMenuOpen = !mobileMenuOpen;

            if (mobileMenuOpen) {
                sidebar.classList.remove('-translate-x-full');
                sidebar.classList.add('translate-x-0');
                sidebarOverlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                sidebarOverlay.classList.add('hidden');
            }
        }

        // Fungsi untuk toggle sidebar pada tampilan desktop
        function toggleDesktopSidebar(e) {
            e.preventDefault();
            sidebarOpen = !sidebarOpen;

            if (sidebarOpen) {
                sidebar.classList.remove('sidebar-collapsed');
                sidebar.classList.add('sidebar-expanded');
                if (mainContent) {
                    mainContent.style.marginLeft = '0';
                }
            } else {
                sidebar.classList.remove('sidebar-expanded');
                sidebar.classList.add('sidebar-collapsed');
                if (mainContent) {
                    mainContent.style.marginLeft = '0';
                }
            }
        }


        // Event listener untuk tombol toggle sidebar mobile
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', toggleMobileSidebar);
        }

        // Event listener untuk tombol toggle sidebar desktop
        if (sidebarToggleDesktop) {
            sidebarToggleDesktop.addEventListener('click', toggleDesktopSidebar);
        }

        // Event listener untuk overlay sidebar (menutup sidebar saat overlay diklik)
        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', function() {
                mobileMenuOpen = false;
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                sidebarOverlay.classList.add('hidden');
            });
        }

        // Event listener untuk tombol close di sidebar
        const sidebarClose = document.getElementById('sidebarClose');
        if (sidebarClose) {
            sidebarClose.addEventListener('click', function(e) {
                e.preventDefault();
                mobileMenuOpen = false;
                sidebar.classList.add('-translate-x-full');
                sidebar.classList.remove('translate-x-0');
                sidebarOverlay.classList.add('hidden');
            });
        }

        // Menangani perubahan ukuran window untuk responsivitas
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) { // lg breakpoint untuk desktop
                // Mode desktop
                sidebarOverlay.classList.add('hidden');
                mobileMenuOpen = false;
                if (sidebarOpen) {
                    sidebar.classList.remove('-translate-x-full', 'lg:-translate-x-64');
                    sidebar.classList.add('lg:translate-x-0');
                }
            } else {
                // Mode mobile
                if (!mobileMenuOpen) {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('translate-x-0');
                }
            }
        });

        // Fungsi untuk melakukan pencarian real-time
        function performSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            let visibleRows = 0;

            tableRows.forEach(function(row) {
                // Lewatkan baris "tidak ada data"
                if (row.querySelector('td[colspan]')) {
                    return;
                }

                const nama = row.cells[0].textContent.toLowerCase();
                const nim = row.cells[1].textContent.toLowerCase();
                const alamat = row.cells[3].textContent.toLowerCase();

                const isVisible = nama.includes(searchTerm) ||
                    nim.includes(searchTerm) ||
                    alamat.includes(searchTerm);

                row.style.display = isVisible ? '' : 'none';
                if (isVisible) visibleRows++;
            });

            // Tampilkan/sembunyikan pesan tidak ada hasil
            updateNoResultsMessage(visibleRows, searchTerm);
        }

        // Fungsi untuk mengupdate pesan "tidak ada hasil"
        function updateNoResultsMessage(visibleRows, searchTerm) {
            let noResultsRow = document.querySelector('#no-results-row');

            if (visibleRows === 0 && searchTerm !== '') {
                if (!noResultsRow) {
                    noResultsRow = document.createElement('tr');
                    noResultsRow.id = 'no-results-row';
                    noResultsRow.innerHTML = '<td colspan="5" class="text-center py-8 text-gray-500">Tidak ada data yang sesuai dengan pencarian Anda.</td>';
                    document.querySelector('tbody').appendChild(noResultsRow);
                }
                noResultsRow.style.display = '';
            } else if (noResultsRow) {
                noResultsRow.style.display = 'none';
            }
        }

        // Event listener untuk pencarian real-time
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                performSearch();
            });

            // Event listener untuk klik ikon pencarian
            const searchIcon = searchInput.parentElement.querySelector('svg');
            if (searchIcon) {
                searchIcon.addEventListener('click', function() {
                    searchInput.focus();
                });
            }
        }

        // Menambahkan shortcut keyboard
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K untuk fokus ke pencarian
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }

            // Escape untuk membersihkan pencarian
            if (e.key === 'Escape' && document.activeElement === searchInput) {
                searchInput.value = '';
                performSearch();
                searchInput.blur();
            }
        });

        // Sistem Notifikasi Toast
        function showToast(type, title, message, duration = 3000) {
            const container = document.getElementById('toast-container');
            if (!container) return;
            
            // ID unik untuk setiap toast
            const toastId = 'toast-' + Date.now() + Math.random().toString(36).substr(2, 9);
            
            // Mapping ikon berdasarkan tipe notifikasi
            const iconMap = {
                success: `<svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>`,
                error: `<svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>`,
                info: `<svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>`
            };

            // Mapping warna latar belakang berdasarkan tipe
            const bgColorMap = {
                success: 'bg-green-50 border-green-300',
                error: 'bg-red-50 border-red-300',
                info: 'bg-blue-50 border-blue-300'
            };

            // Mapping warna teks berdasarkan tipe
            const textColorMap = {
                success: 'text-green-800',
                error: 'text-red-800',
                info: 'text-blue-800'
            };

            // Membuat elemen toast baru
            const toast = document.createElement('div');
            toast.id = toastId;
            toast.className = `${bgColorMap[type]} ${textColorMap[type]} w-full shadow-xl rounded-xl pointer-events-auto border-2 transform transition-all duration-500 ease-out translate-x-full opacity-0 mb-3`;
            
            // HTML konten toast dengan progress bar
            toast.innerHTML = `
                <div class="relative overflow-hidden">
                    <div class="p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                ${iconMap[type]}
                            </div>
                            <div class="ml-3 flex-1">
                                <h3 class="text-sm font-bold">${title}</h3>
                                <p class="text-sm mt-1 opacity-90">${message}</p>
                            </div>
                        </div>
                    </div>
                    <div class="toast-progress w-full" id="progress-${toastId}" style="transition: width ${duration}ms linear; width: 100%;"></div>
                </div>
            `;
            
            container.appendChild(toast);
            
            // Animasi masuk dengan delay untuk appearance yang halus
            setTimeout(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
                toast.classList.add('translate-x-0', 'opacity-100');
                
                // Mulai animasi progress bar
                const progressBar = document.getElementById(`progress-${toastId}`);
                if (progressBar) {
                    setTimeout(() => {
                        progressBar.style.width = '0%';
                    }, 100);
                }
            }, 50);
            
            // Otomatis menutup toast setelah durasi tertentu
            const timeoutId = setTimeout(() => {
                closeToast(toastId);
            }, duration);
            
            // Simpan timeout ID untuk cleanup
            toast.dataset.timeoutId = timeoutId;
        }

        // Fungsi untuk menutup toast
        function closeToast(toastId) {
            const toast = document.getElementById(toastId);
            if (toast) {
                // Bersihkan timeout jika ada
                if (toast.dataset.timeoutId) {
                    clearTimeout(toast.dataset.timeoutId);
                }
                
                // Animasi keluar
                toast.classList.add('translate-x-full', 'opacity-0', 'scale-95');
                toast.classList.remove('translate-x-0', 'opacity-100');
                
                // Hapus elemen setelah animasi selesai
                setTimeout(() => {
                    if (toast && toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 500);
            }
        }

        // Tampilkan notifikasi jika ada
        <?php if ($notification): ?>
        showToast('<?php echo $notification['type']; ?>', '<?php echo addslashes($notification['title']); ?>', '<?php echo addslashes($notification['message']); ?>');
        <?php endif; ?>
        
        // Fungsi debug untuk testing toast (dapat dihapus setelah testing)
        window.testToast = function(type = 'success') {
            const messages = {
                success: { title: 'Berhasil!', message: 'Data mahasiswa berhasil ditambahkan!' },
                error: { title: 'Error!', message: 'Terjadi kesalahan saat menyimpan data!' },
                info: { title: 'Info', message: 'Ini adalah notifikasi informasi!' }
            };
            showToast(type, messages[type].title, messages[type].message);
        };

        // Menangani tombol hapus dengan konsistensi yang lebih baik
        function initDeleteButtons() {
            const deleteButtons = document.querySelectorAll('.delete-btn:not([data-initialized])');
            deleteButtons.forEach(button => {
                button.setAttribute('data-initialized', 'true');
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const confirmMessage = this.getAttribute('data-confirm');
                    const nama = this.getAttribute('data-nama');
                    const href = this.getAttribute('href');
                    const originalHTML = this.innerHTML;
                    
                    if (confirm(confirmMessage)) {
                        // Tampilkan status loading
                        this.innerHTML = `
                            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span>Menghapus...</span>
                        `;
                        this.style.pointerEvents = 'none';
                        this.style.opacity = '0.7';
                        
                        // Simulasi loading untuk feedback pengguna
                        setTimeout(() => {
                            window.location.href = href;
                        }, 800);
                    }
                    // Jika user cancel, tombol tetap normal (tidak ada perubahan)
                });
            });
        }

        // Inisialisasi tombol delete
        initDeleteButtons();

        // Re-inisialisasi tombol delete ketika konten berubah (untuk konten dinamis)
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'childList') {
                    initDeleteButtons();
                }
            });
        });

        // Observasi perubahan pada table body
        const tableBody = document.querySelector('tbody');
        if (tableBody) {
            observer.observe(tableBody, { childList: true, subtree: true });
        }
    });
</script>

<?php include 'layout/footer.php'; ?>