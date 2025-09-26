<?php
// Pastikan sesi sudah dimulai
session_start();
// Gunakan jalur absolut untuk koneksi agar lebih stabil
$project_root = $_SERVER['DOCUMENT_ROOT'] . '/madrasah_almunir';
include $project_root . '/config/koneksi.php';

// Cek apakah ada permintaan POST dari Ajax
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // Jika aksinya adalah 'aktifkan'
    if ($action === 'aktifkan' && isset($_POST['id'])) {
        $id = $_POST['id'];

        // Mulai transaksi untuk memastikan kedua query berhasil atau gagal bersamaan
        $koneksi->begin_transaction();

        try {
            // Query 1: Ubah semua status menjadi 'Non Aktif'
            $stmt1 = $koneksi->prepare("UPDATE tahun_ajaran SET status = 'Non Aktif'");
            $stmt1->execute();
            $stmt1->close();

            // Query 2: Ubah status yang dipilih menjadi 'Aktif'
            $stmt2 = $koneksi->prepare("UPDATE tahun_ajaran SET status = 'Aktif' WHERE id = ?");
            $stmt2->bind_param("i", $id);
            $stmt2->execute();
            $stmt2->close();

            // Commit transaksi jika kedua query berhasil
            $koneksi->commit();
            
            // Simpan ID tahun ajaran yang aktif di sesi
            $_SESSION['tahun_ajaran_aktif'] = $id;

            // Beri respons sukses
            header('Content-Type: application/json');
            echo json_encode(['status' => 'success', 'message' => 'Tahun ajaran berhasil diaktifkan']);

        } catch (mysqli_sql_exception $exception) {
            // Rollback transaksi jika terjadi kesalahan
            $koneksi->rollback();
            
            // Beri respons gagal
            http_response_code(500);
            header('Content-Type: application/json');
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengaktifkan tahun ajaran: ' . $exception->getMessage()]);
        }
    } else {
        http_response_code(400); // Bad Request
        header('Content-Type: application/json');
        echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid']);
    }
} else {
    http_response_code(400); // Bad Request
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Permintaan tidak valid']);
}
?>