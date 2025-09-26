<?php
if (isset($_FILES['sql_file'])) {
    $sqlFile = $_FILES['sql_file']['tmp_name'];

    // Perintah restore
    $perintah = "mysql -u root madrasah_almunir < $sqlFile";
    exec($perintah, $output, $result_code);

    if ($result_code === 0) {
        echo "<script>alert('Restore berhasil!'); window.location.href='../main.php?page=backup_restore';</script>";
    } else {
        echo "<script>alert('Restore gagal! Pastikan file SQL valid.'); window.history.back();</script>";
    }
}
