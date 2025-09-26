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

// Ambil data kelas untuk dropdown filter
$kelas_query = mysqli_query($conn, "SELECT id_kelas, nama_kelas FROM kelas ORDER BY nama_kelas ASC");
if (!$kelas_query) {
    die("Error saat mengambil data kelas: " . mysqli_error($conn));
}

// Query utama untuk data santri
$query = "SELECT s.*, k.nama_kelas 
          FROM santri s 
          LEFT JOIN kelas k ON s.idkelas = k.id_kelas 
          ORDER BY s.nmsantri ASC";
$data_santri = mysqli_query($conn, $query);
if (!$data_santri) {
    die("Error saat mengambil data santri: " . mysqli_error($conn));
}
?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
    <div class="card-header bg-dark">
        <div class="row align-items-center">
            <div class="col-md-5 text-left">
                <a href="main.php?page=tambah_santri" class="btn btn-sm btn-success">
                    <i class="fas fa-plus"></i> Tambah Santri
                </a>
                <a href="main.php?page=import_santri" class="btn btn-sm btn-secondary"><i class="fas fa-file-import"></i> Import Data</a>
            </div>
            <div class="col-md-4 text-center">
                <h3 class="card-title text-uppercase text-warning font-weight-bold m-0" style="font-size: 2rem;">
                    Data Santri
                </h3>
            </div>
            <div class="col-md-3 text-right">
                <div class="form-row align-items-center justify-content-end">
                    <div class="col-auto">
                        <select id="filter-kelas" class="form-control form-control-sm bg-dark text-white border-secondary">
                            <option value="">Semua Kelas</option>
                            <?php mysqli_data_seek($kelas_query, 0); ?>
                            <?php while($kelas = mysqli_fetch_assoc($kelas_query)): ?>
                                <option value="<?= htmlspecialchars($kelas['nama_kelas']) ?>"><?= htmlspecialchars($kelas['nama_kelas']) ?></option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-auto">
                        <select id="filter-status" class="form-control form-control-sm bg-dark text-white border-secondary">
                            <option value="">Semua Status</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Lulus">Lulus</option>
                            <option value="Pindah">Pindah</option>
                            <option value="Drop Out">Drop Out</option>
                        </select>
                    </div>
                    <!-- PERBAIKAN: Tombol "Tampilkan" ditambahkan kembali -->
                    <div class="col-auto">
                        <button id="btn-filter" class="btn btn-sm btn-info">Tampilkan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelSantri" class="table table-bordered table-hover table-dark">
                <thead class="thead-light text-center">
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">NISN</th>
                        <th class="text-center">Nama Santri</th>
                        <th class="text-center">Jenis Kelamin</th>
                        <th class="text-center">Kelas</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; ?>
                    <?php while ($d = mysqli_fetch_assoc($data_santri)) : ?>
                        <tr>
                            <td class="text-center"><?= $no++; ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['nissantri']) ?></td>
                            <td><?= htmlspecialchars($d['nmsantri']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['jk_santri']) ?></td>
                            <td class="text-center"><?= htmlspecialchars($d['nama_kelas']) ?></td>
                            <td class="text-center">
                                <span class="badge px-2 py-1" style="background-color: <?= $d['statussantri'] == 'Aktif' ? '#28a745' : '#6c757d' ?>;">
                                    <?= htmlspecialchars($d['statussantri']) ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="main.php?page=edit_santri&id=<?= $d['idsantri'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <button class="btn btn-danger btn-sm" onclick="confirmHapus(<?= $d['idsantri'] ?>)" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    // Inisialisasi DataTable
    var table = $('#tabelSantri').DataTable({
        "language": { "search": "Cari Cepat:", "info": "Menampilkan _START_ sampai _END_ dari _TOTAL_ santri" },
        "searching": true,
        "dom": 't<"d-flex justify-content-between align-items-center mt-3"<"text-muted"i><"text-muted"l>p>'
    });

    // Fungsi filter kustom untuk DataTables
    $.fn.dataTable.ext.search.push(
        function (settings, data, dataIndex) {
            const selectedKelas = $('#filter-kelas').val().trim().toLowerCase();
            const selectedStatus = $('#filter-status').val().trim().toLowerCase();
            const rowKelas = (data[4] || '').trim().toLowerCase();
            const rowStatus = (data[5] || '').trim().toLowerCase();

            let matchKelas = (selectedKelas === "") || (rowKelas === selectedKelas);
            let matchStatus = (selectedStatus === "") || (rowStatus === selectedStatus);
            
            return matchKelas && matchStatus;
        }
    );

    // PERBAIKAN: Menerapkan filter saat tombol #btn-filter di-klik
    $('#btn-filter').on('click', function() {
        table.draw();
    });

});

function confirmHapus(id) {
    // Fungsi hapus (akan kita buat nanti jika diperlukan)
    alert('Fungsi hapus untuk ID ' + id + ' belum diimplementasikan.');
}
</script>

