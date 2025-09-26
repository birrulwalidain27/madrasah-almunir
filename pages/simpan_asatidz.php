<?php
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip            = trim($_POST['nip']);
    $nama           = trim($_POST['nama']);
    $jenis_kelamin  = trim($_POST['jenis_kelamin']);
    $tempat_lahir   = trim($_POST['tempat_lahir']);
    $tanggal_lahir  = $_POST['tanggal_lahir']; // format dd/mm/yyyy dari Flatpickr
    $no_hp          = trim($_POST['no_hp']);
    $email          = trim($_POST['email']);

    // Validasi wajib diisi
    if (empty($nip) || empty($nama) || empty($jenis_kelamin) || empty($tempat_lahir) || empty($tanggal_lahir)) {
        header("Location: ../layouts/main.php?page=tambah_asatidz&error=kosong");
        exit;
    }

    // Konversi tanggal ke format Y-m-d
    $tanggal_lahir = date('Y-m-d', strtotime(str_replace('/', '-', $tanggal_lahir)));

    // Simpan ke database (TANPA FOTO)
    // PERBAIKAN: Mengganti $koneksi menjadi $conn dan menghapus kolom foto
    $stmt = $conn->prepare("INSERT INTO asatidz (nip, nama_lengkap, jenis_kelamin, tempat_lahir, tanggal_lahir, no_hp, email) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?)");
    
    // PERBAIKAN: Menyesuaikan tipe data bind_param (dari 8 's' menjadi 7 's')
    $stmt->bind_param("sssssss", $nip, $nama, $jenis_kelamin, $tempat_lahir, $tanggal_lahir, $no_hp, $email);

    if ($stmt->execute()) {
        header("Location: ../layouts/main.php?page=data_asatidz&status=berhasil");
    } else {
        header("Location: ../layouts/main.php?page=data_asatidz&status=gagal");
    }

    $stmt->close();
    exit;
}
?>

