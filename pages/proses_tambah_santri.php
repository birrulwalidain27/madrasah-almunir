<?php
// Mengaktifkan pelaporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Pastikan sesi sudah dimulai jika belum ada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Mengatur header respons sebagai JSON
header('Content-Type: application/json');

// Memanggil file koneksi
include '../config/koneksi.php';

// Cek sesi dan koneksi
if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['status' => 'error', 'message' => 'Sesi berakhir, silakan login kembali.']);
    exit;
}
if (!$conn) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => 'Koneksi ke database gagal.']);
    exit;
}

// Hanya proses jika metode request adalah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil semua data dari formulir
    $nissantri = $_POST['nissantri'] ?? null;
    $nmsantri = $_POST['nmsantri'] ?? null;
    $jk_santri = $_POST['jk_santri'] ?? null;
    $tmptLahir = $_POST['tmptLahir'] ?? null;
    $tglLahirSntri = $_POST['tglLahirSntri'] ?? null;
    $idKelas = $_POST['idKelas'] ?? null;
    $statussantri = $_POST['statussantri'] ?? null;
    $statusKeluarga = $_POST['statusKeluarga'] ?? null;
    $anakKe = $_POST['anakKe'] ?? null;
    $sekolah = $_POST['sekolah'] ?? null;
    $nmOrtuIbu = $_POST['nmOrtuIbu'] ?? null;
    $nmOrtu = $_POST['nmOrtu'] ?? null;
    $alamatOrtu = $_POST['alamatOrtu'] ?? null;
    $noHpOrtu = $_POST['noHpOrtu'] ?? null;
    $noHpSantri = $_POST['noHpSantri'] ?? null;
    $saldo = $_POST['saldo'] ?? 0;
    
    // Validasi sederhana
    if (empty($nissantri) || empty($nmsantri) || empty($idKelas)) {
        echo json_encode(['status' => 'error', 'message' => 'NIS, Nama, dan Kelas wajib diisi.']);
        exit;
    }

    // PERBAIKAN: Proses foto dinonaktifkan untuk sementara
    $foto_nama = null;

    // Query untuk menyimpan data santri ke database
    $sql = "INSERT INTO santri (nissantri, nmsantri, jk_santri, tmptLahir, tglLahirSntri, idkelas, statussantri, statusKeluarga, anakKe, sekolah, nmOrtuIbu, nmOrtu, alamatOrtu, noHpOrtu, noHpSantri, saldo, foto) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssisssssssssds", $nissantri, $nmsantri, $jk_santri, $tmptLahir, $tglLahirSntri, $idKelas, $statussantri, $statusKeluarga, $anakKe, $sekolah, $nmOrtuIbu, $nmOrtu, $alamatOrtu, $noHpOrtu, $noHpSantri, $saldo, $foto_nama);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Data santri baru berhasil disimpan (tanpa foto).']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan data ke database. Error: ' . $stmt->error]);
    }
    
    $stmt->close();

} else {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Metode permintaan tidak valid.']);
}
?>

