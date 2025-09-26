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
    $hapusUsername = $_GET['hapus'];
    if ($_SESSION['user']['username'] !== $hapusUsername) {
        $stmt = $conn->prepare("DELETE FROM pengguna WHERE username = ?");
        $stmt->bind_param("s", $hapusUsername);
        $stmt->execute();
        $stmt->close();
    }
    echo "<script>window.location.href = 'main.php?page=data_pengguna';</script>";
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM pengguna ORDER BY nama ASC");
?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
    <div class="card-header bg-dark">
        <!-- PERBAIKAN: Mengubah pembagian kolom menjadi 5-4-3 untuk menggeser judul ke kanan -->
        <div class="row align-items-center">
            <div class="col-md-5 text-left">
                <a href="main.php?page=tambah_pengguna" class="btn btn-success">
                    <i class="fas fa-user-plus"></i> Tambah Pengguna
                </a>
            </div>
            <div class="col-md-5 text-center">
                <h3 class="card-title text-uppercase text-warning font-weight-bold m-0" style="font-size: 2rem;">
                    Data Pengguna
                </h3>
            </div>
            <div class="col-md-2 text-right">
                <!-- KOTAK PENCARIAN DITEMPATKAN LANGSUNG DI SINI -->
                <div class="input-group input-group-sm" style="width: 100%;">
                    <input type="text" id="searchBox" class="form-control bg-dark border-secondary text-white" placeholder="Cari pengguna...">
                    <div class="input-group-append">
                        <span class="input-group-text bg-secondary border-secondary text-white"><i class="fas fa-search"></i></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelPengguna" class="table table-bordered table-hover table-dark">
                <thead class="thead-light text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Username</th>
                        <th class="text-center">Nama Lengkap</th>
                        <th class="text-center">Level</th>
                        <th class="text-center">No HP</th>
                        <th class="text-center">Email</th>
                        <th class="text-center">Alamat</th>
                        <th class="text-center">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while ($d = mysqli_fetch_assoc($data)) : ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['username']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['nama']) ?></td>
                            <td class="text-center"><?= ucfirst(htmlspecialchars($d['level'])) ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['no_hp']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['email']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['alamat']) ?></td>
                            <td class="text-center">
                                <button class="btn btn-info btn-sm" onclick='previewPengguna(<?= json_encode($d) ?>)' title="Preview"><i class="fas fa-eye"></i></button>
                                <a href="main.php?page=edit_pengguna&username=<?= urlencode($d['username']) ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-danger btn-sm" onclick="confirmHapus('<?= $d['username'] ?>')" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Audio -->
<audio id="sound-click" src="../assets/sounds/click.wav" preload="auto"></audio>
<audio id="sound-success" src="../assets/sounds/success.wav" preload="auto"></audio>

<!-- Script Khusus Halaman Ini -->
<script>
    $(document).ready(function() {
        var table = $('#tabelPengguna').DataTable({
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data",
                "zeroRecords": "Tidak ada data yang cocok",
                "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                "infoEmpty": "Menampilkan 0 dari 0 data",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "paginate": { "next": "Berikutnya", "previous": "Sebelumnya" }
            },
            // Menyembunyikan kotak pencarian default dari DataTables
            "searching": true,
            "dom": 't<"d-flex justify-content-between align-items-center mt-3"<"text-muted"i><"text-muted"l>p>'
        });

        // Menghubungkan kotak pencarian kustom kita dengan fungsi pencarian DataTables
        $('#searchBox').on('keyup', function() {
            table.search(this.value).draw();
        });
    });

    function playSound(id) {
        const s = document.getElementById(id);
        if (s) { s.currentTime = 0; s.play(); }
    }
    
    function confirmHapus(username) {
        playSound('sound-click');
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: `Pengguna "${username}" akan dihapus secara permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'main.php?page=data_pengguna&hapus=' + encodeURIComponent(username);
            }
        });
    }

    function previewPengguna(user) {
        playSound('sound-click');
        Swal.fire({
            title: `<i class="fas fa-user-circle text-info"></i> ${user.nama}`,
            html: `
                <table class="table table-sm text-white text-left">
                    <tr><th style="width:120px">Username</th><td>: ${user.username}</td></tr>
                    <tr><th>Level</th><td>: ${user.level}</td></tr>
                    <tr><th>No. HP</th><td>: ${user.no_hp}</td></tr>
                    <tr><th>Email</th><td>: ${user.email}</td></tr>
                    <tr><th>Alamat</th><td>: ${user.alamat}</td></tr>
                </table>
            `,
            background: '#343a40',
            confirmButtonColor: '#3085d6',
            confirmButtonText: 'Tutup'
        });
    }
</script>

