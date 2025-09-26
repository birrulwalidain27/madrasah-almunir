<?php
include "../config/koneksi.php";
$id = $_POST['id'];

// Matikan semua
mysqli_query($koneksi, "UPDATE tahun_ajaran SET status='Tidak Aktif'");
// Aktifkan yang dipilih
mysqli_query($koneksi, "UPDATE tahun_ajaran SET status='Aktif' WHERE id='$id'");
?>
