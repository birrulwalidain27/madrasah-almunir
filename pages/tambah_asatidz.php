<?php include '../config/koneksi.php'; ?>

<div class="card bg-dark text-white border border-secondary">
    <div class="card-header bg-dark">
        <h3 class="card-title text-uppercase text-primary font-weight-bold">Tambah Asatidz</h3>
    </div>

    <div class="card-body">
        <?php if (isset($_GET['error'])) : ?>
            <div class="alert alert-danger">
                <?php
                switch ($_GET['error']) {
                    case 'kosong':
                        echo "Harap lengkapi semua data yang wajib diisi.";
                        break;
                    case 'db':
                        echo "Terjadi kesalahan saat menyimpan ke database.";
                        break;
                    default:
                        echo "Kesalahan tidak diketahui.";
                }
                ?>
            </div>
        <?php endif; ?>

        <!-- PERBAIKAN: Menghapus enctype="multipart/form-data" karena sudah tidak ada upload file -->
        <form action="../pages/simpan_asatidz.php" method="POST">

            <div class="form-group">
                <label>NIP</label>
                <input type="text" name="nip" class="form-control bg-dark text-white" required>
            </div>

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control bg-dark text-white" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" class="form-control bg-dark text-white" required>
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tempat Lahir</label>
                <input type="text" name="tempat_lahir" class="form-control bg-dark text-white" required>
            </div>

            <div class="form-group">
                <label>Tanggal Lahir</label>
                <input type="text" name="tanggal_lahir" class="form-control bg-dark text-white datepicker" placeholder="dd/mm/yyyy" required>
            </div>

            <div class="form-group">
                <label>No. HP</label>
                <input type="text" name="no_hp" class="form-control bg-dark text-white">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control bg-dark text-white">
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="main.php?page=data_asatidz" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>

