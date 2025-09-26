<?php
session_start();
// Mengaktifkan pelaporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Menyertakan file koneksi sekali saja di awal
include_once __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Madrasah Diniyah Al-Munir</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="../favicon.ico" type="image/x-icon">

    <!-- Google Font: Poppins -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free/css/all.min.css">
    <!-- AdminLTE Theme style -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <!-- Custom CSS Anda -->
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/css/form-dark.css">

</head>
<!-- PERBAIKAN: Menghapus kelas 'sidebar-collapse' -->
<body class="hold-transition sidebar-mini layout-fixed dark-mode">

<div class="wrapper">
    <?php include 'navbar.php'; ?>
    <?php include 'sidebar.php'; ?>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <?php
            $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';
            $page_path = __DIR__ . '/../pages/' . $page . '.php';
            if (file_exists($page_path)) {
                // $conn sudah tersedia dari atas
                include $page_path;
            } else {
                echo "<section class='content'><div class='container-fluid'><div class='alert alert-danger'>Halaman tidak ditemukan.</div></div></section>";
            }
        ?>
    </div>
    
    <!-- Main Footer -->
    <footer class="main-footer">
        <strong>&copy; <?= date('Y') ?> Madrasah Diniyah Al-Munir.</strong>
        All rights reserved.
        <div class="float-right d-none d-sm-inline-block">
            Developed with ❤️ by Tim IT Al-Munir
        </div>
    </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- DataTables & Plugins -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- Flatpickr -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

<!-- Custom Application Script -->
<script>
    // Menunggu DOM siap
    document.addEventListener('DOMContentLoaded', function () {
        // Inisialisasi Flatpickr
        flatpickr(".datepicker", {
            dateFormat: "d/m/Y",
            locale: "id",
        });

        // Inisialisasi Tooltip
        $('[data-toggle="tooltip"]').tooltip();
    });

    // Fungsi Global
    function playSound(id) {
        const sound = document.getElementById(id);
        if (sound) {
            sound.currentTime = 0;
            sound.play();
        }
    }

    function konfirmasiLogout() {
        playSound('sound-click');
        Swal.fire({
            title: 'Keluar dari aplikasi?',
            text: "Anda akan logout dari sistem.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Logout',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '../logout.php';
            }
        });
    }
</script>

<!-- Suara Aplikasi (opsional) -->
<audio id="sound-click" src="../assets/sounds/click.wav" preload="auto"></audio>
<audio id="sound-success" src="../assets/sounds/success.wav" preload="auto"></audio>

</body>
</html>

