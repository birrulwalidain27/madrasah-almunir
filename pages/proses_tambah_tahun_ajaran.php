<?php
// Pastikan sesi sudah dimulai jika belum ada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Gunakan jalur absolut untuk koneksi agar lebih stabil
$project_root = $_SERVER['DOCUMENT_ROOT'] . '/madrasah_almunir';
include $project_root . '/config/koneksi.php';

// Periksa sesi untuk keamanan
if (!isset($_SESSION['user'])) {
    http_response_code(401); // Unauthorized
    echo json_encode(['status' => 'error', 'message' => 'Sesi berakhir, silakan login kembali.']);
    exit;
}

// Penting: Mengatur header untuk memberitahu browser bahwa responsnya adalah JSON
header('Content-Type: application/json');

// Hanya proses jika metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun_hijriyah = trim($_POST['tahun_hijriyah']);
    $tahun_masehi   = trim($_POST['tahun_masehi']);
    $status         = strtolower(trim($_POST['status']));

    // Validasi sederhana
    if (empty($tahun_hijriyah) || empty($tahun_masehi) || empty($status)) {
        echo json_encode(['status' => 'error', 'message' => 'Semua kolom wajib diisi.']);
        exit;
    }

    // Ubah format status agar konsisten
    $status_db = ($status === 'aktif') ? 'Aktif' : 'Non Aktif';

    try {
        // Mulai transaksi untuk memastikan semua query berhasil
        $koneksi->begin_transaction();
        
        // Cek apakah status yang dipilih adalah "Aktif"
        if ($status_db === 'Aktif') {
            // Jika "Aktif", ubah semua tahun ajaran lain menjadi "Non Aktif"
            $stmt_update = $koneksi->prepare("UPDATE tahun_ajaran SET status = 'Non Aktif'");
            $stmt_update->execute();
            $stmt_update->close();
        }

        // Gunakan prepared statement untuk memasukkan data baru
        $stmt_insert = $koneksi->prepare("INSERT INTO tahun_ajaran (tahun_hijriyah, tahun_masehi, status) VALUES (?, ?, ?)");
        $stmt_insert->bind_param("sss", $tahun_hijriyah, $tahun_masehi, $status_db);
        $stmt_insert->execute();
        $stmt_insert->close();

        // Commit transaksi jika semua query berhasil
        $koneksi->commit();

        // Kirim respons sukses dalam format JSON
        echo json_encode(['status' => 'success', 'message' => 'Data tahun ajaran berhasil disimpan.']);

    } catch (mysqli_sql_exception $e) {
        // Rollback transaksi jika terjadi kesalahan
        $koneksi->rollback();
        http_response_code(500); // Internal Server Error
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Metode permintaan tidak valid.']);
}
?>