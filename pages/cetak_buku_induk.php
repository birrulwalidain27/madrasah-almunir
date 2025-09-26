<?php
// Tampilkan semua pesan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Perbaikan jalur koneksi dengan file yang ada di folder yang sama
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: main.php?page=data_santri");
    exit;
}

$id_santri = $_GET['id'];

$stmt = $koneksi->prepare("SELECT s.*, k.nama_kelas, k.tingkat FROM santri s LEFT JOIN kelas k ON s.idKelas = k.id_kelas WHERE s.idsantri = ?");
$stmt->bind_param("i", $id_santri);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    echo "Data santri tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Buku Induk Santri</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body { font-family: 'Times New Roman', Times, serif; }
        .container { max-width: 800px; margin: auto; padding-top: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header img { max-width: 100px; }
        .header h4, .header h5 { margin: 0; }
        .title { text-align: center; margin-bottom: 30px; }
        .info-table th, .info-table td { border: none; padding: 5px; vertical-align: top; }
        .info-table th { width: 150px; font-weight: normal; }
        .info-table tr td:first-child { width: 10px; text-align: center; }
        
        /* CSS untuk cetak */
        @media print {
            body { -webkit-print-color-adjust: exact; color-adjust: exact; }
            .btn-print { display: none; }
        }
    </style>
</head>
<body>

<div class="container">
    <button class="btn btn-info btn-print" onclick="window.print()">
        <i class="fas fa-print"></i> Cetak
    </button>
    <hr class="btn-print">

    <div class="header">
        <img src="../assets/images/logo-madrasah.png" alt="Logo Madrasah">
        <h4 class="font-weight-bold">MADRASAH AL-MUNIR</h4>
        <h5>Jl. Contoh No. 123, Kel. Suka-suka, Kec. Maju-terus</h5>
        <h5>Telp: (021) 123456 | Email: almunir@gmail.com</h5>
    </div>
    <hr style="border-top: 2px solid black;">

    <div class="title">
        <h4 class="font-weight-bold">BUKU INDUK SANTRI</h4>
    </div>

    <table class="info-table table-borderless">
        <tbody>
            <tr>
                <th>NIS</th>
                <td>:</td>
                <td><?= htmlspecialchars($data['nissantri']) ?></td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td>:</td>
                <td><?= htmlspecialchars($data['nmsantri']) ?></td>
            </tr>
            <tr>
                <th>Jenis Kelamin</th>
                <td>:</td>
                <td><?= htmlspecialchars($data['jk_santri']) ?></td>
            </tr>
            <tr>
                <th>Kelas</th>
                <td>:</td>
                <td><?= htmlspecialchars($data['tingkat'] . ' ' . $data['nama_kelas']) ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td>:</td>
                <td><?= htmlspecialchars($data['statussantri']) ?></td>
            </tr>
            <tr>
                <th>Tempat, Tanggal Lahir</th>
                <td>:</td>
                <td><?= htmlspecialchars($data['tmptLahir'] . ', ' . $data['tglLahirSntri']) ?></td>
            </tr>
            <tr>
                <th>Alamat</th>
                <td>:</td>
                <td><?= htmlspecialchars($data['almt_santri']) ?></td>
            </tr>
            </tbody>
    </table>
    
    <div style="margin-top: 50px; text-align: right;">
        <p>........... , <?= date('d M Y') ?></p>
        <p>Mengetahui,</p>
        <br><br><br>
        <p>(...............................)</p>
    </div>
</div>

</body>
</html>