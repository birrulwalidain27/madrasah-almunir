<?php
// Memanggil file koneksi di awal
if (!isset($conn)) {
    include '../config/koneksi.php';
}

// Cek jika session belum dimulai
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

// Proses hapus data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $hapus = mysqli_query($conn, "DELETE FROM asatidz WHERE id = '$id'");
    if ($hapus) {
        echo "<script>window.location.href = 'main.php?page=data_asatidz&status=hapus_berhasil';</script>";
        exit;
    } else {
        echo "<script>window.location.href = 'main.php?page=data_asatidz&status=hapus_gagal';</script>";
        exit;
    }
}

$status = $_GET['status'] ?? '';
$data = mysqli_query($conn, "SELECT * FROM asatidz ORDER BY nama_lengkap ASC");
?>

<!-- Pesan Notifikasi (SweetAlert2) -->
<?php if ($status === 'berhasil' || $status === 'update_berhasil' || $status === 'hapus_berhasil') : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: 'Proses data Asatidz berhasil.', timer: 2000, showConfirmButton: false });
        });
    </script>
<?php elseif ($status === 'gagal' || $status === 'update_gagal' || $status === 'hapus_gagal') : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({ icon: 'error', title: 'Gagal!', text: 'Terjadi kesalahan saat memproses data.', timer: 2500, showConfirmButton: false });
        });
    </script>
<?php endif; ?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
    <div class="card-header bg-dark">
        <div class="row align-items-center">
            <div class="col-md-5 text-left">
                <a href="main.php?page=tambah_asatidz" class="btn btn-success">
                    <i class="fas fa-user-plus"></i> Tambah Asatidz
                </a>
            </div>
            <div class="col-md-4 text-center">
                <h3 class="card-title text-uppercase text-warning font-weight-bold m-0" style="font-size: 2rem;">
                    Data Asatidz
                </h3>
            </div>
            <div class="col-md-3 text-right">
                <!-- PERBAIKAN: Kotak pencarian diletakkan langsung di HTML -->
                <div class="input-group input-group-sm" style="width: 100%;">
                    <input type="text" id="searchBoxAsatidz" class="form-control bg-dark border-secondary text-white" placeholder="Cari asatidz...">
                    <div class="input-group-append">
                        <span class="input-group-text bg-secondary border-secondary text-white"><i class="fas fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelAsatidz" class="table table-bordered table-hover table-dark">
                <thead class="thead-light text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">NIP</th>
                        <th class="text-center">Nama Lengkap</th>
                        <th class="text-center">Jenis Kelamin</th>
                        <th class="text-center">No. HP</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1;
                    while ($row = mysqli_fetch_assoc($data)) { ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['nip']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['jenis_kelamin']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['no_hp']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($row['email']) ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-info mx-1" onclick='previewAsatidz(<?= json_encode($row) ?>)' data-toggle="tooltip" title="Preview"><i class="fas fa-eye"></i></button>
                                <a href="main.php?page=edit_asatidz&id=<?= $row['id'] ?>" class="btn btn-sm btn-primary mx-1" data-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></a>
                                <button onclick="confirmHapus(<?= $row['id'] ?>)" class="btn btn-sm btn-danger mx-1" data-toggle="tooltip" title="Hapus"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Suara Aplikasi -->
<audio id="sound-click" src="../assets/sounds/click.wav" preload="auto"></audio>

<!-- Script Khusus Halaman Ini -->
<script>
    $(document).ready(function() {
        var table = $('#tabelAsatidz').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data",
                "zeroRecords": "Tidak ada data yang cocok",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 dari 0 data",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "paginate": { "next": "Berikutnya", "previous": "Sebelumnya" }
            },
            // Menyembunyikan kotak pencarian default
            "searching": true,
            "dom": 't<"d-flex justify-content-between align-items-center mt-3"<"text-muted"i><"text-muted"l>p>'
        });

        // PERBAIKAN: Menghubungkan kotak pencarian yang sudah ada dengan fungsi search
        $('#searchBoxAsatidz').on('keyup', function() {
            table.search(this.value).draw();
        });

        $('[data-toggle="tooltip"]').tooltip();
    });

    function playSound(id) {
        const s = document.getElementById(id);
        if (s) { s.currentTime = 0; s.play(); }
    }

    function confirmHapus(id) {
        playSound('sound-click');
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'main.php?page=data_asatidz&hapus=' + id;
            }
        });
    }

    function previewAsatidz(a) {
        playSound('sound-click');
        Swal.fire({
            title: `<i class="fas fa-user-circle text-info"></i> ${a.nama_lengkap}`,
            html: `
                <table class="table text-white table-sm text-left">
                    <tr><th style="width:120px">NIP</th><td>: ${a.nip}</td></tr>
                    <tr><th>Jenis Kelamin</th><td>: ${a.jenis_kelamin}</td></tr>
                    <tr><th>Tempat Lahir</th><td>: ${a.tempat_lahir}</td></tr>
                    <tr><th>Tanggal Lahir</th><td>: ${new Date(a.tanggal_lahir).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' })}</td></tr>
                    <tr><th>No HP</th><td>: ${a.no_hp}</td></tr>
                    <tr><th>Email</th><td>: ${a.email}</td></tr>
                </table>
            `,
            background: '#343a40',
            confirmButtonText: 'Tutup'
        });
    }
</script>

