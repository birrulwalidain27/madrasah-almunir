<?php
// Pastikan sesi sudah dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
// Memanggil file koneksi
include '../config/koneksi.php';

// Periksa sesi untuk keamanan
if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Sesi berakhir, silakan login kembali.']);
    exit;
}

// Mengatur header respons sebagai JSON
header('Content-Type: application/json');

// Hanya proses jika metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];

    // Jika aksinya adalah 'hapus'
    if ($action === 'hapus' && isset($_POST['id'])) {
        $id = $_POST['id'];

        try {
            // Gunakan prepared statement untuk menghapus data santri
            // PERBAIKAN: Menggunakan $conn dan nama kolom 'idsantri' yang benar
            $stmt = $conn->prepare("DELETE FROM santri WHERE idsantri = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $stmt->close();
            
            // Beri respons sukses
            echo json_encode(['status' => 'success', 'message' => 'Data santri berhasil dihapus.']);

        } catch (mysqli_sql_exception $exception) {
            
            // Beri respons gagal
            http_response_code(500);
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus data: ' . $exception->getMessage()]);
        }
    } else {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'Aksi tidak valid']);
    }
} else {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'Permintaan tidak valid']);
}
?>
