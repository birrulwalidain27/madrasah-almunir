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

// Mengambil username dari URL
$username_lama = $_GET['username'] ?? '';
if (!$username_lama) {
    echo "<div class='alert alert-danger'>Username tidak ditemukan.</div>";
    exit;
}

// Proses simpan perubahan (UPDATE)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id       = $_POST['id'];
    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $no_hp    = $_POST['no_hp'];
    $email    = $_POST['email'];
    $alamat   = $_POST['alamat'];
    $level    = $_POST['level'];
    
    // Query update data
    $stmt = $conn->prepare("UPDATE pengguna SET nama=?, username=?, no_hp=?, email=?, alamat=?, level=? WHERE id=?");
    $stmt->bind_param("ssssssi", $nama, $username, $no_hp, $email, $alamat, $level, $id);

    if ($stmt->execute()) {
        // Redirect dengan pesan sukses menggunakan JavaScript
        echo "<script>
            window.location.href = '../layouts/main.php?page=data_pengguna&status=update_berhasil';
        </script>";
        exit;
    } else {
        echo "<script>
            window.location.href = '../layouts/main.php?page=data_pengguna&status=update_gagal';
        </script>";
        exit;
    }
    $stmt->close();
}

// Mengambil data pengguna yang akan di-edit
$query = mysqli_prepare($conn, "SELECT * FROM pengguna WHERE username = ?");
mysqli_stmt_bind_param($query, "s", $username_lama);
mysqli_stmt_execute($query);
$result = mysqli_stmt_get_result($query);
$pengguna = mysqli_fetch_assoc($result);

if (!$pengguna) {
    echo "<div class='alert alert-danger'>Data pengguna tidak ditemukan.</div>";
    exit;
}
?>

<div class="card bg-dark text-white border border-secondary">
    <div class="card-header bg-dark text-center">
        <h3 class="card-title text-uppercase text-warning font-weight-bold" style="font-size: 1.8rem;">
            Edit Pengguna
        </h3>
    </div>
    <div class="card-body text-white">
        <!-- Form mengirim data ke halaman ini sendiri -->
        <form method="POST">
            <input type="hidden" name="id" value="<?= $pengguna['id'] ?>">

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control bg-dark text-white" value="<?= htmlspecialchars($pengguna['nama']) ?>" required>
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control bg-dark text-white" value="<?= htmlspecialchars($pengguna['username']) ?>" required>
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="no_hp" class="form-control bg-dark text-white" value="<?= htmlspecialchars($pengguna['no_hp'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control bg-dark text-white" value="<?= htmlspecialchars($pengguna['email'] ?? '') ?>">
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control bg-dark text-white"><?= htmlspecialchars($pengguna['alamat'] ?? '') ?></textarea>
            </div>

            <div class="form-group">
                <label>Level</label>
                <select name="level" class="form-control bg-dark text-white" required>
                    <option value="admin" <?= $pengguna['level'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                    <option value="bendahara" <?= $pengguna['level'] == 'bendahara' ? 'selected' : '' ?>>Bendahara</option>
                    <option value="kepala" <?= $pengguna['level'] == 'kepala' ? 'selected' : '' ?>>Kepala Madrasah</option>
                </select>
            </div>

            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Simpan Perubahan</button>
            <a href="main.php?page=data_pengguna" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>

