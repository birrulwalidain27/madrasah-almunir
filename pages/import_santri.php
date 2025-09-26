<?php
// Pastikan sesi sudah dimulai dan user login
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../config/koneksi.php';
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}
?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
    <div class="card-header bg-dark">
        <h3 class="card-title text-uppercase text-warning font-weight-bold m-0">Import Data Santri</h3>
    </div>
    <div class="card-body">
        <form action="../pages/aksi_import.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="file_import">Pilih File CSV/Excel:</label>
                <input type="file" class="form-control-file bg-light text-dark" id="file_import" name="file_import" required>
                <small class="form-text text-muted">Hanya file dengan format .csv yang diterima.</small>
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Unggah dan Proses</button>
            <a href="main.php?page=data_santri" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>