<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = $_POST['id'];
    $nama     = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $no_hp    = mysqli_real_escape_string($koneksi, $_POST['no_hp']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $alamat   = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $level    = $_POST['level'];

    $query = mysqli_query($koneksi, "UPDATE pengguna SET 
        nama = '$nama', 
        username = '$username', 
        no_hp = '$no_hp', 
        email = '$email', 
        alamat = '$alamat', 
        level = '$level' 
        WHERE id = '$id'");

    if ($query) {
        header("Location: ../layouts/main.php?page=data_pengguna&sukses=1");
        exit;
    } else {
        echo "Gagal menyimpan perubahan.";
    }
}
?>
