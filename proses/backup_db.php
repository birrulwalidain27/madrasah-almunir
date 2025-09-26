<?php
date_default_timezone_set('Asia/Jakarta');

// Konfigurasi database
$host     = "localhost";
$user     = "root";
$password = "";
$database = "madrasah_almunir";

// Nama file backup
$filename = "backup_" . $database . "_" . date("Y-m-d_H-i-s") . ".sql";

// Lokasi folder backup
$backup_folder = "../backup/";
$filepath = $backup_folder . $filename;

// Pastikan folder backup ada
if (!is_dir($backup_folder)) {
    mkdir($backup_folder, 0755, true);
}

// Path ke mysqldump
$mysqldump = "C:\\xampp\\mysql\\bin\\mysqldump";

// Perintah backup
$command = "\"$mysqldump\" --user=$user --password=$password --host=$host $database > \"$filepath\"";

// Jalankan perintah
exec($command, $output, $result);

// Cek hasil
if ($result === 0) {
    echo "<script>
        alert('✅ Backup database berhasil! File disimpan di folder backup.');
        window.location.href='../index.php';
    </script>";
} else {
    echo "<script>
        alert('❌ Backup database gagal!');
        window.location.href='../index.php';
    </script>";
}
?>
