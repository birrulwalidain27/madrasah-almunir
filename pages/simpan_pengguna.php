<?php
// Mengaktifkan pelaporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Memanggil file koneksi
include '../config/koneksi.php';

// Cek jika metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Ambil data dari formulir
    $nama     = trim($_POST['nama']);
    $username = trim($_POST['username']);
    $password_plain = trim($_POST['password']);
    $no_hp    = trim($_POST['no_hp']);
    $email    = trim($_POST['email']);
    $alamat   = trim($_POST['alamat']);
    $level    = trim($_POST['level']);

    // Validasi field wajib tidak boleh kosong
    if (empty($nama) || empty($username) || empty($level)) {
        header("Location: ../layouts/main.php?page=tambah_pengguna&error=kosong");
        exit;
    }

    // Cek jika username sudah ada
    $stmt_cek = $conn->prepare("SELECT username FROM pengguna WHERE username = ?");
    $stmt_cek->bind_param("s", $username);
    $stmt_cek->execute();
    $stmt_cek->store_result();

    if ($stmt_cek->num_rows > 0) {
        header("Location: ../layouts/main.php?page=tambah_pengguna&error=username");
        exit;
    }
    $stmt_cek->close();

    // Atur password: jika kosong, gunakan default. Jika diisi, enkripsi dengan MD5
    if (empty($password_plain)) {
        $password_md5 = md5("123456"); // Password default
    } else {
        if (strlen($password_plain) < 6) {
            header("Location: ../layouts/main.php?page=tambah_pengguna&error=passwordpendek");
            exit;
        }
        $password_md5 = md5($password_plain);
    }

    // Simpan data ke database menggunakan prepared statement
    $stmt = $conn->prepare("INSERT INTO pengguna (nama, username, password, level, no_hp, email, alamat) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $nama, $username, $password_md5, $level, $no_hp, $email, $alamat);

    if ($stmt->execute()) {
        header("Location: ../layouts/main.php?page=data_pengguna&status=berhasil");
    } else {
        header("Location: ../layouts/main.php?page=tambah_pengguna&error=db");
    }

    $stmt->close();
    exit;
}
?>
