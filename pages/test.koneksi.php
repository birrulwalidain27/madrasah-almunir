<?php
// Halaman Tes Koneksi Database
// Lokasi: pages/tes_koneksi.php

if (basename($_SERVER['PHP_SELF']) == basename(__FILE__)) {
    die('Akses langsung tidak diizinkan.');
}

echo "<h1>Halaman Tes Koneksi Database</h1>";
echo "<hr>";

// Langkah 1: Memanggil file koneksi
echo "<p><strong>Langkah 1:</strong> Mencoba memuat file `config/koneksi.php`...</p>";
include_once __DIR__ . '/../config/koneksi.php';

// Langkah 2: Memeriksa variabel koneksi
if (isset($conn) && $conn) {
    echo "<p style='color: lightgreen;'><strong>BERHASIL:</strong> Variabel koneksi \$conn berhasil ditemukan.</p>";
} else {
    die("<p style='color: red;'><strong>GAGAL:</strong> Variabel koneksi \$conn TIDAK ditemukan. Silakan periksa kembali isi file `config/koneksi.php` Anda.</p>");
}
echo "<hr>";

// Langkah 3: Menjalankan query yang sangat sederhana
echo "<p><strong>Langkah 2:</strong> Mencoba menjalankan query sederhana ke tabel `users`...</p>";
$query_test = "SELECT username FROM users LIMIT 1";
$hasil_test = mysqli_query($conn, $query_test);

if ($hasil_test) {
    echo "<p style='color: lightgreen;'><strong>BERHASIL:</strong> Query sederhana berhasil dijalankan.</p>";
    $user_data = mysqli_fetch_assoc($hasil_test);
    echo "<p>Data pengguna pertama yang ditemukan: <strong>" . htmlspecialchars($user_data['username']) . "</strong></p>";
    echo "<hr>";
    echo "<h3>KESIMPULAN: Koneksi database Anda BEKERJA DENGAN BAIK. Masalahnya ada pada salah satu query di file `dashboard.php` yang asli.</h3>";
} else {
    echo "<p style='color: red;'><strong>GAGAL:</strong> Query sederhana GAGAL.</p>";
    echo "<p><strong>Pesan Error dari MySQL:</strong> " . mysqli_error($conn) . "</p>";
}
?>
