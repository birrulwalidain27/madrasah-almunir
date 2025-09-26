<?php
// Mendapatkan halaman yang sedang aktif dari URL
$current_page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Grup halaman untuk setiap menu utama, agar menu tetap terbuka
$master_data_pages = ['data_pengguna', 'data_asatidz', 'data_santri', 'tahun_ajaran', 'data_kelas', 'mata_pelajaran', 'kenaikan_kelas', 'kelulusan'];
$akademik_pages = ['jadwal_pelajaran', 'absensi_asatidz', 'rekap_absensi_asatidz'];
$kesantrian_pages = ['prestasi_santri', 'bimbingan_konseling', 'tahfidz_santri', 'rekap_absensi_santri'];
$keuangan_pages = ['pembayaran_spp', 'kas_madrasah', 'tabungan_santri', 'laporan_keuangan'];
$backup_pages = ['backup_database', 'restore_database'];

// Cek apakah menu utama sedang aktif
$is_master_active = in_array($current_page, $master_data_pages);
$is_akademik_active = in_array($current_page, $akademik_pages);
$is_kesantrian_active = in_array($current_page, $kesantrian_pages);
$is_keuangan_active = in_array($current_page, $keuangan_pages);
$is_backup_active = in_array($current_page, $backup_pages);
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="main.php" class="brand-link">
        <img src="../assets/img/logo.png" alt="Logo" class="brand-image elevation-3" style="opacity: .9; width: 40px; height: 40px; object-fit: cover;">
        <span class="brand-text font-weight-light">Madrasah Al-Munir</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" data-accordion="false" role="menu">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="main.php?page=dashboard" class="nav-link <?= $current_page == 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Master Data -->
                <li class="nav-item <?= $is_master_active ? 'menu-open' : '' ?>">
                    <a href="#" class="nav-link <?= $is_master_active ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-database"></i>
                        <p>Master Data <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="main.php?page=data_pengguna" class="nav-link <?= $current_page == 'data_pengguna' ? 'active' : '' ?>"><i class="fas fa-users-cog nav-icon"></i><p>Data Pengguna</p></a></li>
                        <li class="nav-item"><a href="main.php?page=data_asatidz" class="nav-link <?= $current_page == 'data_asatidz' ? 'active' : '' ?>"><i class="fas fa-chalkboard-teacher nav-icon"></i><p>Data Asatidz</p></a></li>
                        <li class="nav-item"><a href="main.php?page=data_santri" class="nav-link <?= $current_page == 'data_santri' ? 'active' : '' ?>"><i class="fas fa-user-graduate nav-icon"></i><p>Data Santri</p></a></li>
                        <li class="nav-item"><a href="main.php?page=tahun_ajaran" class="nav-link <?= $current_page == 'tahun_ajaran' ? 'active' : '' ?>"><i class="fas fa-calendar-alt nav-icon"></i><p>Tahun Ajaran</p></a></li>
                        <li class="nav-item"><a href="main.php?page=data_kelas" class="nav-link <?= $current_page == 'data_kelas' ? 'active' : '' ?>"><i class="fas fa-door-open nav-icon"></i><p>Data Kelas</p></a></li>
                        <li class="nav-item"><a href="main.php?page=mata_pelajaran" class="nav-link <?= $current_page == 'mata_pelajaran' ? 'active' : '' ?>"><i class="fas fa-book-open nav-icon"></i><p>Mata Pelajaran</p></a></li>
                        <li class="nav-item"><a href="main.php?page=kenaikan_kelas" class="nav-link <?= $current_page == 'kenaikan_kelas' ? 'active' : '' ?>"><i class="fas fa-layer-group nav-icon"></i><p>Kenaikan Kelas</p></a></li>
                        <li class="nav-item"><a href="main.php?page=kelulusan" class="nav-link <?= $current_page == 'kelulusan' ? 'active' : '' ?>"><i class="fas fa-graduation-cap nav-icon"></i><p>Kelulusan</p></a></li>
                    </ul>
                </li>
                
                <!-- Data Akademik -->
                <li class="nav-item <?= $is_akademik_active ? 'menu-open' : '' ?>">
                    <a href="#" class="nav-link <?= $is_akademik_active ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-book-reader"></i>
                        <p>Data Akademik <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="main.php?page=jadwal_pelajaran" class="nav-link <?= $current_page == 'jadwal_pelajaran' ? 'active' : '' ?>"><i class="fas fa-calendar-day nav-icon"></i><p>Jadwal Pelajaran</p></a></li>
                        <li class="nav-item"><a href="main.php?page=absensi_asatidz" class="nav-link <?= $current_page == 'absensi_asatidz' ? 'active' : '' ?>"><i class="fas fa-user-check nav-icon"></i><p>Absensi Asatidz</p></a></li>
                        <li class="nav-item"><a href="main.php?page=rekap_absensi_asatidz" class="nav-link <?= $current_page == 'rekap_absensi_asatidz' ? 'active' : '' ?>"><i class="fas fa-chart-bar nav-icon"></i><p>Rekap Absensi Asatidz</p></a></li>
                    </ul>
                </li>

                <!-- Kesantrian -->
                <li class="nav-item <?= $is_kesantrian_active ? 'menu-open' : '' ?>">
                    <a href="#" class="nav-link <?= $is_kesantrian_active ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Kesantrian <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="main.php?page=prestasi_santri" class="nav-link <?= $current_page == 'prestasi_santri' ? 'active' : '' ?>"><i class="fas fa-trophy nav-icon"></i><p>Prestasi Santri</p></a></li>
                        <li class="nav-item"><a href="main.php?page=bimbingan_konseling" class="nav-link <?= $current_page == 'bimbingan_konseling' ? 'active' : '' ?>"><i class="fas fa-hands-helping nav-icon"></i><p>Bimbingan Konseling</p></a></li>
                        <li class="nav-item"><a href="main.php?page=tahfidz_santri" class="nav-link <?= $current_page == 'tahfidz_santri' ? 'active' : '' ?>"><i class="fas fa-quran nav-icon"></i><p>Tahfidz Santri</p></a></li>
                        <li class="nav-item"><a href="main.php?page=rekap_absensi_santri" class="nav-link <?= $current_page == 'rekap_absensi_santri' ? 'active' : '' ?>"><i class="fas fa-chart-pie nav-icon"></i><p>Rekap Absensi Santri</p></a></li>
                    </ul>
                </li>

                <!-- Quiz/Ujian Online -->
                 <li class="nav-item">
                    <a href="main.php?page=quiz_ujian" class="nav-link <?= $current_page == 'quiz_ujian' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-edit"></i>
                        <p>Quiz/Ujian Online</p>
                    </a>
                </li>
                
                <!-- Keuangan -->
                 <li class="nav-item <?= $is_keuangan_active ? 'menu-open' : '' ?>">
                    <a href="#" class="nav-link <?= $is_keuangan_active ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-wallet"></i>
                        <p>Keuangan <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="main.php?page=pembayaran_spp" class="nav-link <?= $current_page == 'pembayaran_spp' ? 'active' : '' ?>"><i class="fas fa-file-invoice-dollar nav-icon"></i><p>Pembayaran SPP</p></a></li>
                        <li class="nav-item"><a href="main.php?page=kas_madrasah" class="nav-link <?= $current_page == 'kas_madrasah' ? 'active' : '' ?>"><i class="fas fa-cash-register nav-icon"></i><p>Kas Madrasah</p></a></li>
                        <li class="nav-item"><a href="main.php?page=tabungan_santri" class="nav-link <?= $current_page == 'tabungan_santri' ? 'active' : '' ?>"><i class="fas fa-piggy-bank nav-icon"></i><p>Tabungan Santri</p></a></li>
                        <li class="nav-item"><a href="main.php?page=laporan_keuangan" class="nav-link <?= $current_page == 'laporan_keuangan' ? 'active' : '' ?>"><i class="fas fa-print nav-icon"></i><p>Laporan Keuangan</p></a></li>
                    </ul>
                </li>
                
                <!-- Komunikasi -->
                <li class="nav-header">KOMUNIKASI</li>
                 <li class="nav-item">
                    <a href="main.php?page=kirim_tagihan" class="nav-link <?= $current_page == 'kirim_tagihan' ? 'active' : '' ?>">
                        <i class="nav-icon fab fa-whatsapp"></i>
                        <p>Kirim Tagihan Santri</p>http://localhost/madrasah_almunir/layouts/main.php
                    </a>
                </li>
                 <li class="nav-item">
                    <a href="main.php?page=pengumuman_massal" class="nav-link <?= $current_page == 'pengumuman_massal' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-bullhorn"></i>
                        <p>Pengumuman Massal</p>
                    </a>
                </li>

                <!-- Pengaturan -->
                 <li class="nav-header">PENGATURAN</li>
                <li class="nav-item <?= $is_backup_active ? 'menu-open' : '' ?>">
                    <a href="#" class="nav-link <?= $is_backup_active ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-server"></i>
                        <p>Backup & Restore <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item"><a href="proses/backup_db.php" class="nav-link"><i class="fas fa-database nav-icon"></i><p>Backup Database</p></a></li>
                        <li class="nav-item"><a href="main.php?page=restore_database" class="nav-link <?= $current_page == 'restore_database' ? 'active' : '' ?>"><i class="fas fa-upload nav-icon"></i><p>Restore Database</p></a></li>
                    </ul>
                </li>

                <!-- Logout -->
                <li class="nav-item">
                    <a href="#" class="nav-link text-danger" onclick="konfirmasiLogout();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Keluar</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>
