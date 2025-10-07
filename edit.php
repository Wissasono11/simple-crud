<?php 
include 'layout/header.php'; 
require_once 'controllers/read.php';

// Inisialisasi MahasiswaReader
$reader = new MahasiswaReader();

// Ambil ID dari parameter GET
$id = $_GET['id'] ?? '';
if (empty($id)) {
    header('Location: index.php?error=data_not_found');
    exit;
}

// Cari data mahasiswa berdasarkan ID
$data_mhs = $reader->getById($id);

// Jika data tidak ditemukan, redirect ke index
if (!$data_mhs) {
    header('Location: index.php?error=data_not_found');
    exit;
}
?>

<!-- Sidebar Overlay untuk mobile -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden lg:hidden"></div>

<?php include 'layout/sidebar.php'; ?>

<header class="p-6 bg-white border-b border-gray-100">
    <div class="flex items-center space-x-4">
        <!-- Desktop Sidebar Toggle -->
        <button id="sidebarToggleDesktop" class="hidden lg:block p-2 rounded-lg hover:bg-gray-100 transition-colors duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M19 3H5C3.89543 3 3 3.89543 3 5V19C3 20.1046 3.89543 21 5 21H19C20.1046 21 21 20.1046 21 19V5C21 3.89543 20.1046 3 19 3Z" stroke="#636566" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M9 3V21" stroke="#636566" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div>
            <h2 class="text-2xl font-semibold text-gray-800">Edit Data Mahasiswa</h2>
            <p class="text-gray-600 text-sm">Perbarui informasi mahasiswa <?php echo htmlspecialchars($data_mhs['nama']); ?></p>
        </div>
    </div>
</header>

<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
    <div class="bg-white p-8 rounded-lg shadow-md">
        <?php
        // Tampilkan pesan error jika ada
        if (isset($_GET['error'])) {
            $error_msg = '';
            switch ($_GET['error']) {
                case 'missing_field':
                    $field = $_GET['field'] ?? 'unknown';
                    $error_msg = 'Field ' . ucfirst($field) . ' harus diisi!';
                    break;
                case 'nim_exists':
                    $nim = $_GET['nim'] ?? '';
                    $error_msg = 'NIM ' . htmlspecialchars($nim) . ' sudah terdaftar!';
                    break;
                case 'save_failed':
                    $error_msg = 'Gagal menyimpan data. Silakan coba lagi.';
                    break;
                case 'system_error':
                    $error_msg = 'Terjadi kesalahan sistem. Silakan coba lagi.';
                    break;
                default:
                    $error_msg = 'Terjadi kesalahan. Silakan coba lagi.';
            }
            echo '<div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">' . $error_msg . '</div>';
        }
        ?>
        
        <form action="controllers/update.php?id=<?php echo $id; ?>" method="POST">
            <div class="mb-4">
                <label for="nama" class="block text-gray-700 text-sm font-bold mb-2">Nama</label>
                <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($data_mhs['nama']); ?>" class="shadow appearance-none border border-gray-200 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-gray-100 transition-all duration-200" required>
            </div>
            <div class="mb-4">
                <label for="nim" class="block text-gray-700 text-sm font-bold mb-2">NIM</label>
                <input type="text" id="nim" name="nim" value="<?php echo htmlspecialchars($data_mhs['nim']); ?>" class="shadow appearance-none border border-gray-200 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-gray-100 transition-all duration-200" required>
            </div>
            <div class="mb-4">
                <label for="tanggal_lahir" class="block text-gray-700 text-sm font-bold mb-2">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo htmlspecialchars($data_mhs['tanggal_lahir']); ?>" class="shadow appearance-none border border-gray-200 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-gray-100 transition-all duration-200" required>
            </div>
            <div class="mb-6">
                <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">Alamat</label>
                <textarea id="alamat" name="alamat" rows="4" class="shadow appearance-none border border-gray-200 rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-gray-100 transition-all duration-200" required><?php echo htmlspecialchars($data_mhs['alamat']); ?></textarea>
            </div>
            <div class="flex items-center justify-between">
                <button type="submit" class="bg-[#0F172A] hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-full focus:outline-none focus:ring-2 focus:ring-[#0F172A] transition-all duration-200">
                    Update
                </button>
                <a href="index.php" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-6 rounded-full transition-all duration-200 inline-block">
                    Batal
                </a>
            </div>
        </form>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Toggle Functionality
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarToggleDesktop = document.getElementById('sidebarToggleDesktop');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const mainContent = document.querySelector('.flex-1.flex.flex-col.overflow-hidden');

    let sidebarOpen = true; // Desktop default state
    let mobileMenuOpen = false; // Mobile default state

    // Toggle function for mobile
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

    // Toggle function for desktop
    function toggleDesktopSidebar(e) {
        e.preventDefault();
        sidebarOpen = !sidebarOpen;

        if (sidebarOpen) {
            // Expanded mode
            sidebar.classList.remove('sidebar-collapsed');
            sidebar.classList.add('sidebar-expanded');
            if (mainContent) {
                mainContent.style.marginLeft = '0';
            }
        } else {
            // Collapsed mode (mini sidebar)
            sidebar.classList.remove('sidebar-expanded');
            sidebar.classList.add('sidebar-collapsed');
            if (mainContent) {
                mainContent.style.marginLeft = '0';
            }
        }
    }

    // Event listeners
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', toggleMobileSidebar);
    }

    if (sidebarToggleDesktop) {
        sidebarToggleDesktop.addEventListener('click', toggleDesktopSidebar);
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            mobileMenuOpen = false;
            sidebar.classList.add('-translate-x-full');
            sidebar.classList.remove('translate-x-0');
            sidebarOverlay.classList.add('hidden');
        });
    }

    // Form validation and enhancement
    const form = document.querySelector('form');
    const submitBtn = form.querySelector('button[type="submit"]');
    
    form.addEventListener('submit', function(e) {
        // Show loading state
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = `
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Menyimpan...
        `;
        submitBtn.disabled = true;
        
        // Allow form to submit normally
        return true;
    });

    // Auto-hide error messages after 5 seconds
    const alertMessages = document.querySelectorAll('.bg-red-100');
    alertMessages.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease-out';
            alert.style.opacity = '0';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        }, 5000);
    });

    // Add character counter untuk alamat
    const alamatField = document.getElementById('alamat');
    if (alamatField) {
        const counterDiv = document.createElement('div');
        counterDiv.className = 'text-sm text-gray-500 mt-1';
        counterDiv.id = 'alamat-counter';
        alamatField.parentNode.insertBefore(counterDiv, alamatField.nextSibling);

        function updateCounter() {
            const length = alamatField.value.length;
            counterDiv.textContent = `${length} karakter`;
            
            if (length > 200) {
                counterDiv.className = 'text-sm text-red-500 mt-1';
            } else if (length > 150) {
                counterDiv.className = 'text-sm text-yellow-500 mt-1';
            } else {
                counterDiv.className = 'text-sm text-gray-500 mt-1';
            }
        }

        alamatField.addEventListener('input', updateCounter);
        updateCounter(); // Initial count
    }
});
</script>

<?php include 'layout/footer.php'; ?>