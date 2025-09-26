<?php include '../config/koneksi.php'; ?>

<?php

// Tampilkan error jika ada
$error = $_GET['error'] ?? '';

// Proses simpan data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kelas = trim($_POST['nama_kelas']);
    $wali_kelas = trim($_POST['wali_kelas']);

    if ($nama_kelas == '') {
    header("Location: main.php?page=tambah_kelas&error=kosong");
    exit;
    }
    $simpan = mysqli_query($koneksi, "INSERT INTO kelas (nama_kelas, wali_kelas) VALUES ('$nama_kelas', '$wali_kelas')");

    if ($simpan) {
        echo "<script>window.location.href = 'main.php?page=data_kelas&status=berhasil';</script>";
        exit;

    } else {
        echo "<script>window.location.href = 'main.php?page=tambah_kelas&error=kosong';</script>";
        exit;

    }
}

// Ambil data wali kelas dari asatidz
$asatidz = mysqli_query($koneksi, "SELECT nama_lengkap FROM asatidz ORDER BY nama_lengkap ASC");

?>

<div class="card bg-dark text-white border border-secondary">
  <div class="card-header bg-dark">
    <h3 class="card-title text-uppercase text-primary font-weight-bold fs-2">Tambah Kelas</h3>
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
        <input type="text" name="nama_kelas" class="form-control bg-dark text-white" required>
      </div>

      <div class="form-group">
        <label>Wali Kelas</label>
        <select name="wali_kelas" class="form-control bg-dark text-white">
          <option value="">-- Pilih Wali Kelas --</option>
          <?php while ($a = mysqli_fetch_assoc($asatidz)) : ?>
            <option value="<?= htmlspecialchars($a['nama_lengkap']) ?>"><?= htmlspecialchars($a['nama_lengkap']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Simpan
      </button>
      <a href="main.php?page=data_kelas" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </form>
  </div>
</div>
