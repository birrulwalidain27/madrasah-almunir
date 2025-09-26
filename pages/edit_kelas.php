<?php
include '../config/koneksi.php';
if (!isset($_SESSION['user'])) {
    session_start();
    if (!isset($_SESSION['user'])) {
        header("Location: ../login.php");
        exit;
    }
}

// Ambil ID dari parameter
$id = intval($_GET['id'] ?? 0);

// Ambil data kelas berdasarkan ID
$query = mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas = '$id'");
$kelas = mysqli_fetch_assoc($query);

// Ambil daftar asatidz
$asatidz = mysqli_query($koneksi, "SELECT nama_lengkap FROM asatidz ORDER BY nama_lengkap ASC");

// Cek jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kelas = trim($_POST['nama_kelas']);
    $wali_kelas = trim($_POST['wali_kelas']);

    if ($nama_kelas == '') {
        echo "<script>window.location.href='main.php?page=edit_kelas&id=$id&error=kosong';</script>";
        exit;
    }

    $update = mysqli_query($koneksi, "UPDATE kelas SET nama_kelas='$nama_kelas', wali_kelas='$wali_kelas' WHERE id_kelas='$id'");
    if ($update) {
        echo "<script>window.location.href='main.php?page=data_kelas&status=berhasil_edit';</script>";
        exit;
    } else {
        echo "<script>window.location.href='main.php?page=edit_kelas&id=$id&error=db';</script>";
        exit;
    }
}

$error = $_GET['error'] ?? '';
?>

<div class="card bg-dark text-white border border-secondary">
  <div class="card-header bg-dark">
    <h3 class="card-title text-uppercase text-info font-weight-bold fs-2">Edit Kelas</h3>
  </div>

  <div class="card-body">
    <?php if ($error): ?>
      <div class="alert alert-danger">
        <?php
        switch ($error) {
            case 'kosong': echo "Harap lengkapi semua data yang wajib diisi."; break;
            case 'db': echo "Terjadi kesalahan saat menyimpan ke database."; break;
            default: echo "Kesalahan tidak diketahui.";
        }
        ?>
      </div>
    <?php endif; ?>

    <form method="POST">
      <div class="form-group">
        <label>Nama Kelas</label>
        <input type="text" name="nama_kelas" class="form-control bg-dark text-white" value="<?= htmlspecialchars($kelas['nama_kelas']) ?>" required>
      </div>

      <div class="form-group">
        <label>Wali Kelas</label>
        <select name="wali_kelas" class="form-control bg-dark text-white">
          <option value="">-- Pilih Wali Kelas --</option>
          <?php while ($a = mysqli_fetch_assoc($asatidz)) : ?>
            <option value="<?= htmlspecialchars($a['nama_lengkap']) ?>" <?= ($a['nama_lengkap'] == $kelas['wali_kelas']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($a['nama_lengkap']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Simpan Perubahan
      </button>
      <a href="main.php?page=data_kelas" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </form>
  </div>
</div>
