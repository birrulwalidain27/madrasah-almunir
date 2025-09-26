<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../config/koneksi.php';
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: main.php?page=data_santri");
    exit;
}

$id_santri = $_GET['id'];

// PERBAIKAN: Menggunakan $conn dan nama kolom yang benar 'idsantri'
$stmt = $conn->prepare("SELECT * FROM santri WHERE idsantri = ?");
$stmt->bind_param("i", $id_santri);
$stmt->execute();
$santri_data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$santri_data) {
    // Handle error jika data tidak ditemukan
    exit;
}

// PERBAIKAN: Menggunakan $conn
$kelas_query = mysqli_query($conn, "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
    <div class="card-header bg-dark">
        <h3 class="card-title text-uppercase text-warning font-weight-bold m-0">Edit Data Santri</h3>
    </div>
    <div class="card-body">
        <form action="../pages/aksi_edit_santri.php" method="POST">
            <input type="hidden" name="idsantri" value="<?= htmlspecialchars($santri_data['idsantri']) ?>">

            <div class="form-group">
                <label for="nis">NIS</label>
                <input type="text" class="form-control" id="nis" name="nis" value="<?= htmlspecialchars($santri_data['nissantri']) ?>" required>
            </div>

            <div class="form-group">
                <label for="nama">Nama Santri</label>
                <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($santri_data['nmsantri']) ?>" required>
            </div>

            <div class="form-group">
                <label for="jk">Jenis Kelamin</label>
                <select class="form-control" id="jk" name="jk" required>
                    <option value="Laki-laki" <?= ($santri_data['jk_santri'] == 'Laki-laki') ? 'selected' : '' ?>>Laki-laki</option>
                    <option value="Perempuan" <?= ($santri_data['jk_santri'] == 'Perempuan') ? 'selected' : '' ?>>Perempuan</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="kelas">Kelas</label>
                <select class="form-control" id="kelas" name="kelas" required>
                    <?php while($kelas = mysqli_fetch_assoc($kelas_query)): ?>
                        <!-- PERBAIKAN: Menggunakan nama kolom yang benar 'idkelas' -->
                        <option value="<?= htmlspecialchars($kelas['id_kelas']) ?>" <?= ($santri_data['idkelas'] == $kelas['id_kelas']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kelas['nama_kelas']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" id="status" name="status" required>
                    <option value="Aktif" <?= ($santri_data['statussantri'] == 'Aktif') ? 'selected' : '' ?>>Aktif</option>
                    <option value="Non Aktif" <?= ($santri_data['statussantri'] == 'Non Aktif') ? 'selected' : '' ?>>Non Aktif</option>
                    <option value="Pindah" <?= ($santri_data['statussantri'] == 'Pindah') ? 'selected' : '' ?>>Pindah</option>
                    <option value="Drop Out" <?= ($santri_data['statussantri'] == 'Drop Out') ? 'selected' : '' ?>>Drop Out</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
            <a href="main.php?page=data_santri" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
