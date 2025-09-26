<?php
session_start();
include 'config/koneksi.php';

// Pastikan koneksi berhasil
if (!$conn) {
    // Jika koneksi gagal, jangan lanjutkan dan tampilkan pesan error
    die("Koneksi ke database gagal. Silakan periksa file config/koneksi.php");
}

// Ambil data dari form dengan aman
$username = $_POST['username'];
$password = $_POST['password'];

// PERBAIKAN KEAMANAN: Menggunakan prepared statements untuk mencegah SQL Injection
$query = mysqli_prepare($conn, "SELECT id, username, nama, level FROM pengguna WHERE username = ? AND password = MD5(?)");
mysqli_stmt_bind_param($query, "ss", $username, $password);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$data = mysqli_fetch_assoc($result);

if ($data) {
    // Jika data ditemukan, simpan semua info penting ke dalam session
    $_SESSION['user'] = [
        'id'       => $data['id'],
        'username' => $data['username'],
        'nama'     => $data['nama'],
        'level'    => $data['level']
    ];

    // Alihkan ke halaman utama
    header("Location: layouts/main.php");
    exit;
} else {
    // Jika data tidak cocok, kembalikan ke halaman login dengan pesan error
    header("Location: login.php?error=1");
    exit;
}
?>

