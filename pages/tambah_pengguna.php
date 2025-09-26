<?php
// Cek jika koneksi sudah ada, jika tidak, panggil
if (!isset($conn)) {
    include '../config/koneksi.php';
}
?>

<div class="card bg-dark text-white border border-secondary">
    <div class="card-header bg-dark text-center">
        <!-- PERBAIKAN: Ukuran font judul dikecilkan -->
        <h3 class="card-title text-uppercase text-primary font-weight-bold" style="font-size: 1.2rem;">
            Tambah Pengguna Baru
        </h3>
    </div>
    <div class="card-body text-white">
        <?php if (isset($_GET['error'])) : ?>
            <div class="alert alert-danger">
                <?php
                switch ($_GET['error']) {
                    case 'kosong': echo "Harap isi semua field yang wajib."; break;
                    case 'passwordpendek': echo "Password minimal 6 karakter."; break;
                    case 'username': echo "Username sudah digunakan."; break;
                    case 'email': echo "Format email tidak valid."; break;
                    case 'nohp': echo "Nomor HP hanya boleh angka."; break;
                    case 'db': echo "Terjadi kesalahan saat menyimpan ke database."; break;
                    default: echo "Terjadi kesalahan yang tidak diketahui.";
                }
                ?>
            </div>
        <?php endif; ?>

        <form action="../pages/simpan_pengguna.php" method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control bg-dark text-white" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control bg-dark text-white" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control bg-dark text-white">
                <small class="form-text text-muted">Kosongkan jika ingin memakai password default: <strong>123456</strong></small>
            </div>
            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" class="form-control bg-dark text-white">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control bg-dark text-white">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control bg-dark text-white" rows="2"></textarea>
            </div>
            <div class="form-group">
                <label>Level</label>
                <select name="level" class="form-control bg-dark text-white" required>
                    <option value="">-- Pilih Level --</option>
                    <option value="admin">Admin</option>
                    <option value="bendahara">Bendahara</option>
                    <option value="kepala">Kepala Madrasah</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="main.php?page=data_pengguna" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>

