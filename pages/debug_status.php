<?php
// Jangan gunakan session_start() di sini agar tidak ada konflik
include '../config/koneksi.php';

echo "<pre>";
echo "--- DEBUG STATUS TAHUN AJARAN ---\n";

// Cek koneksi database
if (!$koneksi) {
    die("Koneksi ke database gagal.");
}
echo "Koneksi ke database berhasil.\n";

// Ambil data dari database
$query = "SELECT id, status FROM tahun_ajaran ORDER BY id DESC LIMIT 5";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    echo "ERROR: Query gagal: " . mysqli_error($koneksi) . "\n";
    exit;
}

echo "Data dari database:\n";
$first_status = '';
while ($row = mysqli_fetch_assoc($result)) {
    echo "ID: " . $row['id'] . ", Status: '" . $row['status'] . "'\n";
    if (empty($first_status)) {
        $first_status = $row['status'];
    }
}

echo "\n--- HASIL ANALISIS ---\n";
// Periksa status pertama
$first_status_cleaned = trim($first_status);
if ($first_status_cleaned === 'Aktif') {
    echo "Hasilnya: STATUS AKTIF DITEMUKAN DARI DATABASE.\n";
} else {
    echo "Hasilnya: STATUS AKTIF TIDAK DITEMUKAN DARI DATABASE. Status yang dibaca: '" . $first_status_cleaned . "'\n";
}

echo "KODE UNTUK MEMASTIKAN (trim() == 'Aktif'):\n";
if (trim($first_status) == 'Aktif') {
    echo "KONDISI BENAR. Kode Anda seharusnya menampilkan 'Aktif'.\n";
} else {
    echo "KONDISI SALAH. Ada masalah pada perbandingan.";
}

mysqli_close($koneksi);
echo "\n--- DEBUG SELESAI ---";
echo "</pre>";
?>