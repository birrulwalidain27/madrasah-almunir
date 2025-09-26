<?php
// Mengaktifkan pelaporan error untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Memanggil file koneksi
include '../config/koneksi.php';

// Cek koneksi
if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Mengambil ID dari URL
$id = $_GET['id'] ?? '';
if (!$id) {
    echo "<div class='alert alert-danger'>ID Asatidz tidak ditemukan.</div>";
    exit;
}

// Proses simpan perubahan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nip = $_POST['nip'];
    $nama = $_POST['nama_lengkap'];
    $jk = $_POST['jenis_kelamin'];
    $tempat = $_POST['tempat_lahir'];
    $tanggalInput = $_POST['tanggal_lahir'];
    
    // Konversi tanggal
    $tanggalObj = DateTime::createFromFormat('d/m/Y', $tanggalInput);
    $tgl = $tanggalObj ? $tanggalObj->format('Y-m-d') : null;
    
    $hp = $_POST['no_hp'];
    $email = $_POST['email'];

    // Simpan ke database (TANPA FOTO)
    $stmt = $conn->prepare("UPDATE asatidz SET nip=?, nama_lengkap=?, jenis_kelamin=?, tempat_lahir=?, tanggal_lahir=?, no_hp=?, email=? WHERE id=?");
    $stmt->bind_param("sssssssi", $nip, $nama, $jk, $tempat, $tgl, $hp, $email, $id);

    // PERBAIKAN: Mengganti header() dengan JavaScript redirect
    if ($stmt->execute()) {
        echo "<script>window.location.href = '../layouts/main.php?page=data_asatidz&status=update_berhasil';</script>";
        exit;
    } else {
        echo "<script>window.location.href = '../layouts/main.php?page=data_asatidz&status=update_gagal';</script>";
        exit;
    }
    $stmt->close();
}

// Mengambil data asatidz yang akan di-edit
$query = mysqli_prepare($conn, "SELECT * FROM asatidz WHERE id = ?");
mysqli_stmt_bind_param($query, "i", $id);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<div class='alert alert-danger'>Data asatidz tidak ditemukan.</div>";
    exit;
}
?>

<div class="card bg-dark text-white border border-secondary">
    <div class="card-header bg-dark">
        <h3 class="card-title text-uppercase text-warning font-weight-bold">Edit Data Asatidz</h3>
    </div>
    <div class="card-body">
        <form method="post">
            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control bg-dark text-white" value="<?= htmlspecialchars($row['nip']) ?>" required>
            </div>
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control bg-dark text-white" value="<?= htmlspecialchars($row['nama_lengkap']) ?>" required>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control bg-dark text-white" required>
                    <option value="Laki-laki" <?= $row['jenis_kelamin'] === 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= $row['jenis_kelamin'] === 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control bg-dark text-white" value="<?= htmlspecialchars($row['tempat_lahir']) ?>" required>
            </div>
            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="text" name="tanggal_lahir" class="form-control datepicker bg-dark text-white" value="<?= date('d/m/Y', strtotime($row['tanggal_lahir'])) ?>" required>
            </div>
            <div class="form-group">
                <label>No HP</label>
                <input type="text" name="no_hp" class="form-control bg-dark text-white" value="<?= htmlspecialchars($row['no_hp']) ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control bg-dark text-white" value="<?= htmlspecialchars($row['email']) ?>">
            </div>
            
            <!-- Tombol Aksi -->
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
            <a href="main.php?page=data_asatidz" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Batal
            </a>
        </form>
    </div>
</div>

