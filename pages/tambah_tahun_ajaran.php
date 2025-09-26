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
?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
    <div class="card-header bg-dark">
        <h3 class="card-title text-warning font-weight-bold">Tambah Tahun Ajaran</h3>
    </div>
    <div class="card-body">
        <form id="formTambahTahunAjaran" method="POST">
            <div class="form-group">
                <label for="tahun_hijriyah" class="text-white">Tahun Hijriyah</label>
                <input type="text" name="tahun_hijriyah" id="tahun_hijriyah" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="form-group">
                <label for="tahun_masehi" class="text-white">Tahun Masehi</label>
                <input type="text" name="tahun_masehi" id="tahun_masehi" class="form-control bg-dark text-white border-secondary" required>
            </div>
            <div class="form-group">
                <label for="status" class="text-white">Status</label>
                <select name="status" id="status" class="form-control bg-dark text-white border-secondary" required>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                </select>
            </div>
            <div class="form-group text-right">
                <a href="main.php?page=tahun_ajaran" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    function playSound(id) {
        const s = document.getElementById(id);
        if (s) {
            s.currentTime = 0;
            s.play();
        }
    }
    
    $('#formTambahTahunAjaran').on('submit', function(e) {
        e.preventDefault();
        
        playSound('sound-click');

        Swal.fire({
            title: 'Menyimpan...',
            html: 'Silakan tunggu sebentar.',
            allowOutsideClick: false,
            didOpen: () => Swal.showLoading()
        });

        $.ajax({
            url: '../pages/proses_tambah_tahun_ajaran.php',
            method: 'POST',
            data: $(this).serialize(),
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
                        window.location.href = 'main.php?page=tahun_ajaran';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: response.message,
                        timer: 2500,
                        showConfirmButton: false
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan!',
                    text: 'Terjadi kesalahan saat menyimpan data. Cek koneksi server.',
                    timer: 2500,
                    showConfirmButton: false
                });
                console.log(xhr.responseText);
            }
        });
    });
});
</script>