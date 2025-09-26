<?php
include "../config/koneksi.php";
$id = $_POST['id'];
mysqli_query($koneksi, "DELETE FROM tahun_ajaran WHERE id='$id'");
?>
