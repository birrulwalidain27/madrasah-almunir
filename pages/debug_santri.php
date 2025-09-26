<?php
// Aktifkan semua pesan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Mulai Debugging...</h2>";

// Coba hubungkan ke database dan jalankan query
try {
    // Jalur include harus disesuaikan
    include '../config/koneksi.php';

    if (!$koneksi) {
        throw new Exception("Koneksi ke database gagal.");
    }
    echo "<p>Koneksi ke database berhasil.</p>";

    // Query dari file santri.php
    $query = "SELECT s.*, k.nama_kelas FROM santri s LEFT JOIN kelas k ON s.idKelas = k.id_kelas ORDER BY s.idsantri DESC";
    echo "<p>Mencoba menjalankan query:<br><code>" . htmlspecialchars($query) . "</code></p>";

    $result = mysqli_query($koneksi, $query);

    if (!$result) {
        throw new Exception("Query gagal: " . mysqli_error($koneksi));
    }
    echo "<p style='color:green; font-weight:bold;'>Query berhasil dijalankan!</p>";
    
    // Periksa apakah ada data
    $count = mysqli_num_rows($result);
    if ($count > 0) {
        echo "<p>Jumlah data ditemukan: " . $count . "</p>";
    } else {
        echo "<p>Jumlah data ditemukan: 0. Tabel santri mungkin kosong.</p>";
    }

} catch (Exception $e) {
    echo "<p style='color:red; font-weight:bold;'>ERROR: " . htmlspecialchars($e->getMessage()) . "</p>";
}

echo "<h2>Debugging Selesai.</h2>";
?>