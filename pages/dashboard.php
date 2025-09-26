<?php
// Halaman dashboard.php (Final - Disesuaikan dengan Struktur Database Anda)

// Untuk keamanan, pastikan file ini tidak diakses langsung
if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die('Akses langsung tidak diizinkan.');
}

// Memanggil file koneksi secara langsung di dalam halaman ini
include_once __DIR__ . '/../config/koneksi.php';

// Cek koneksi untuk memastikan
if (!$conn) {
    die("Koneksi ke database gagal dari dashboard.php: " . mysqli_connect_error());
}

// --- FUNGSI UNTUK MENGAMBIL DATA DENGAN AMAN ---
function hitungTotal($koneksi, $query) {
    if (!$koneksi) return 0;
    $hasil_query = mysqli_query($koneksi, $query);
    if ($hasil_query) {
        $data = mysqli_fetch_assoc($hasil_query);
        return $data['total'] ?? 0;
    }
    // Jika query gagal, kembalikan 0 agar halaman tidak error
    return 0;
}

// --- PENGAMBILAN DATA (DENGAN NAMA TABEL & KOLOM YANG BENAR) ---

// Mengambil Tahun Ajaran Aktif
$query_ta = "SELECT * FROM tahun_ajaran WHERE status='Y' LIMIT 1";
$hasil_ta = mysqli_query($conn, $query_ta);
$ta_aktif = mysqli_fetch_array($hasil_ta);

// Menggunakan nama kolom yang benar dari screenshot Anda
$id_ta_aktif = $ta_aktif['id'] ?? 0;
$nama_ta_aktif = '';
if (isset($ta_aktif['tahun_masehi']) && isset($ta_aktif['tahun_hijriyah'])) {
    $nama_ta_aktif = htmlspecialchars($ta_aktif['tahun_masehi'] . ' M / ' . $ta_aktif['tahun_hijriyah'] . ' H');
} else {
    $nama_ta_aktif = 'Tidak Ada';
}


// Hitung data-data utama menggunakan nama kolom yang benar
$santri_total = hitungTotal($conn, "SELECT COUNT(id) as total FROM santri WHERE status='Aktif'");
$asatidz_total = hitungTotal($conn, "SELECT COUNT(id) as total FROM asatidz");
$kelas_total = hitungTotal($conn, "SELECT COUNT(id) as total FROM kelas");
$pengguna_total = hitungTotal($conn, "SELECT COUNT(id) as total FROM pengguna");

?>

<!-- Content Header (Page header) -->
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="#">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <!-- Pesan Selamat Datang -->
        <div class="alert alert-info">
            <h5><i class="icon fas fa-info"></i> Selamat Datang, <?= isset($_SESSION['user']['nama']) ? htmlspecialchars($_SESSION['user']['nama']) : 'Pengguna' ?>!</h5>
            Selamat datang di Aplikasi Madrasah Diniyah Al-Munir.
        </div>

        <!-- Info Boxes -->
        <div class="row">
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                    <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-user-graduate"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Santri Aktif</span>
                        <span class="info-box-number"><?= $santri_total ?></span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-info elevation-1"><i class="fas fa-chalkboard-teacher"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Asatidz</span>
                        <span class="info-box-number"><?= $asatidz_total ?></span>
                    </div>
                </div>
            </div>
            <div class="clearfix hidden-md-up"></div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-door-open"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Kelas</span>
                        <span class="info-box-number"><?= $kelas_total ?></span>
                    </div>
                </div>
            </div>
            <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box mb-3">
                    <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-users-cog"></i></span>
                    <div class="info-box-content">
                        <span class="info-box-text">Pengguna</span>
                        <span class="info-box-number"><?= $pengguna_total ?></span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Placeholder untuk fitur mendatang -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Fitur Mendatang</h3>
            </div>
            <div class="card-body">
                <p>Fitur Laporan Keuangan, Grafik, dan Kalender akan diaktifkan di tahap pengembangan selanjutnya setelah tabel-tabel yang diperlukan dibuat.</p>
            </div>
        </div>

    </div>
</section>

