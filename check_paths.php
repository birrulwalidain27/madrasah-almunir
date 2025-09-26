<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Path yang seharusnya: " . $_SERVER['DOCUMENT_ROOT'] . "/madrasah_almunir/config/koneksi.php" . "<br>";

// Coba include file koneksi
if (file_exists($_SERVER['DOCUMENT_ROOT'] . '/madrasah_almunir/config/koneksi.php')) {
    echo "Status file koneksi: File ditemukan!";
} else {
    echo "Status file koneksi: File TIDAK ditemukan. Ada masalah pada jalur.";
}
?>