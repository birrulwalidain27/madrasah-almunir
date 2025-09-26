<?php
$host     = "localhost";
$user     = "root";
$password = "";
$database = "madrasah_almunir";

// PERBAIKAN: Nama variabel diubah dari $koneksi menjadi $conn
$conn = mysqli_connect($host, $user, $password, $database);

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>

