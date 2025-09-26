<?php
// Pastikan sesi sudah dimulai jika belum ada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../config/koneksi.php';
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

// Ambil data kelas untuk dropdown
$kelas_query = mysqli_query($conn, "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
    <div class="card-header bg-dark">
        <h3 class="card-title text-warning font-weight-bold">Formulir Tambah Santri</h3>
    </div>
    <div class="card-body">
        <form id="formTambahSantri" method="POST" enctype="multipart/form-data">
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="nissantri" class="text-white">NIS Santri</label>
                    <input type="text" name="nissantri" id="nissantri" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="nmsantri" class="text-white">Nama Santri</label>
                    <input type="text" name="nmsantri" id="nmsantri" class="form-control bg-dark text-white border-secondary" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="jk_santri" class="text-white">Jenis Kelamin</label>
                    <select name="jk_santri" id="jk_santri" class="form-control bg-dark text-white border-secondary" required>
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="idKelas" class="text-white">Kelas</label>
                    <select name="idKelas" id="idKelas" class="form-control bg-dark text-white border-secondary" required>
                        <option value="">Pilih Kelas</option>
                        <?php while($kelas = mysqli_fetch_assoc($kelas_query)): ?>
                            <option value="<?= htmlspecialchars($kelas['id_kelas']) ?>"><?= htmlspecialchars($kelas['nama_kelas']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="tmptLahir" class="text-white">Tempat Lahir</label>
                    <input type="text" name="tmptLahir" id="tmptLahir" class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="form-group col-md-6">
                    <label for="tglLahirSntri" class="text-white">Tanggal Lahir</label>
                    <input type="date" name="tglLahirSntri" id="tglLahirSntri" class="form-control bg-dark text-white border-secondary" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="statussantri" class="text-white">Status Santri</label>
                    <select name="statussantri" id="statussantri" class="form-control bg-dark text-white border-secondary" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Non Aktif">Non Aktif</option>
                        <option value="Pindah">Pindah</option>
                        <option value="Drop Out">Drop Out</option>
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="statusKeluarga" class="text-white">Status Keluarga</label>
                    <input type="text" name="statusKeluarga" id="statusKeluarga" class="form-control bg-dark text-white border-secondary">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="anakKe" class="text-white">Anak Ke-</label>
                    <input type="text" name="anakKe" id="anakKe" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="form-group col-md-6">
                    <label for="sekolah" class="text-white">Sekolah Asal</label>
                    <input type="text" name="sekolah" id="sekolah" class="form-control bg-dark text-white border-secondary">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="nmOrtuIbu" class="text-white">Nama Ibu</label>
                    <input type="text" name="nmOrtuIbu" id="nmOrtuIbu" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="form-group col-md-6">
                    <label for="nmOrtu" class="text-white">Nama Ayah</label>
                    <input type="text" name="nmOrtu" id="nmOrtu" class="form-control bg-dark text-white border-secondary">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="alamatOrtu" class="text-white">Alamat Orang Tua</label>
                    <textarea name="alamatOrtu" id="alamatOrtu" class="form-control bg-dark text-white border-secondary"></textarea>
                </div>
                <div class="form-group col-md-6">
                    <label for="noHpOrtu" class="text-white">No. HP Orang Tua</label>
                    <input type="text" name="noHpOrtu" id="noHpOrtu" class="form-control bg-dark text-white border-secondary">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label for="noHpSantri" class="text-white">No. HP Santri</label>
                    <input type="text" name="noHpSantri" id="noHpSantri" class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="form-group col-md-6">
                    <label for="saldo" class="text-white">Saldo</label>
                    <input type="number" name="saldo" id="saldo" class="form-control bg-dark text-white border-secondary" value="0">
                </div>
            </div>
            <div class="form-group">
                <label for="foto" class="text-white">Foto Santri</label>
                <input type="file" name="foto" id="foto" class="form-control-file text-white border-secondary">
            </div>
            <div class="form-group text-right">
                <a href="main.php?page=data_santri" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- PERBAIKAN: Semua link library JS dihapus karena sudah ada di main.php -->
<script>
$(document).ready(function() {
    $('#formTambahSantri').on('submit', function(e) {
        e.preventDefault();
        
        playSound('sound-click');

        Swal.fire({
            title: 'Menyimpan...',
            html: 'Silakan tunggu sebentar.',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        var formData = new FormData(this);

        $.ajax({
            url: '../pages/proses_tambah_santri.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    playSound('sound-success');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = 'main.php?page=data_santri';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: response.message
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan!',
                    text: 'Terjadi kesalahan saat menyimpan data. Cek console untuk detail.'
                });
                console.log(xhr.responseText);
            }
        });
    });
});
</script>

