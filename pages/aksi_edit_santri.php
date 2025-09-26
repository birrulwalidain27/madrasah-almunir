<?php
// Pastikan sesi sudah dimulai dan user login
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

// Pastikan permintaan datang dari form POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil data dari formulir
    $id_santri = $_POST['idsantri'];
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $jk = $_POST['jk'];
    $id_kelas = $_POST['kelas'];
    $status = $_POST['status'];

    // Siapkan prepared statement untuk mencegah SQL Injection
    // PERBAIKAN: Menggunakan $conn dan nama kolom yang benar
    $stmt = $conn->prepare("UPDATE santri SET nissantri = ?, nmsantri = ?, jk_santri = ?, idkelas = ?, statussantri = ? WHERE idsantri = ?");
    $stmt->bind_param("sssisi", $nis, $nama, $jk, $id_kelas, $status, $id_santri);

    // Jalankan query
    if ($stmt->execute()) {
        $message = "Data santri berhasil diperbarui.";
        echo "<script>window.location.href = '../layouts/main.php?page=data_santri&status=success&message=" . urlencode($message) . "';</script>";
        exit;
    } else {
        $message = "Gagal memperbarui data santri: " . $stmt->error;
        echo "<script>window.location.href = '../layouts/main.php?page=data_santri&status=error&message=" . urlencode($message) . "';</script>";
        exit;
    }

    $stmt->close();
} else {
    header("Location: ../layouts/main.php?page=data_santri");
    exit;
}
?>
