<?php
// Hapus baris session_start() di sini
include '../config/koneksi.php';
if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

// Proses hapus via AJAX
if (isset($_GET['hapus'])) {
    $hapusID = $_GET['hapus'];
    $stmt = $koneksi->prepare("DELETE FROM tahun_ajaran WHERE id = ?");
    $stmt->bind_param("i", $hapusID);
    $stmt->execute();
    $stmt->close();
    exit;
}

$data = $query = mysqli_query($conn, "SELECT * FROM tahun_ajaran ORDER BY id DESC") or die(mysqli_error($koneksi));
?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
    <div class="card-header bg-dark">
        <div class="row align-items-center">
            <div class="col-md-4 text-left">
                <a href="main.php?page=tambah_tahun_ajaran" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah Tahun Ajaran
                </a>
            </div>
            <div class="col-md-4 offset-md-1 text-center">
                <h3 class="card-title text-uppercase text-warning font-weight-bold m-0" style="font-size: 2rem;">
                    Data Tahun Ajaran
                </h3>
            </div>
            <div class="col-md-3 text-right" id="custom-search"></div>
        </div>
    </div>

    <div class="table-responsive">
        <table id="tabelTahunAjaran" class="table table-bordered table-hover table-dark">
            <thead class="thead-light text-center">
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-center">Tahun Hijriyah</th>
                    <th class="text-center">Tahun Masehi</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Opsi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; ?>
                <?php while ($d = mysqli_fetch_assoc($data)) : ?>
                    <tr data-id="<?= $d['id'] ?>">
                        <td class="text-center text-white"><?= $no++; ?></td>
                        <td class="text-white"><?= htmlspecialchars($d['tahun_hijriyah']) ?></td>
                        <td class="text-center text-white"><?= htmlspecialchars($d['tahun_masehi']) ?></td>
                        <td class="text-center text-white status-cell">
                            <?php if ($d['status'] == 'Aktif'): ?>
                                <span class="badge badge-success px-3 py-2" style="font-size: 1rem;">Aktif</span>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm aktifkan-btn" data-id="<?= $d['id'] ?>" title="Aktifkan Tahun Ajaran Ini">
                                    <i class="fas fa-check"></i> Non Aktif
                                </button>
                            <?php endif; ?>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-info btn-sm" onclick='previewTahunAjaran(<?= json_encode($d) ?>)' title="Preview"><i class="fas fa-eye"></i></button>
                            <button class="btn btn-warning btn-sm" onclick="confirmEdit(<?= $d['id'] ?>)" title="Edit"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-danger btn-sm hapus-btn" data-id="<?= $d['id'] ?>" title="Hapus"><i class="fas fa-trash-alt"></i></button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<audio id="sound-click" src="../assets/sounds/click.wav" preload="auto"></audio>
<audio id="sound-success" src="../assets/sounds/iphone.mp3" preload="auto"></audio>

<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap4.min.css">

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

<script>
$(document).ready(function () {
    const table = $('#tabelTahunAjaran').DataTable({
        language: {
            search: "",
            searchPlaceholder: "Cari tahun ajaran..."
        },
        responsive: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Data Tahun Ajaran'
            },
            {
                extend: 'pdfHtml5',
                title: 'Data Tahun Ajaran',
                orientation: 'landscape',
                pageSize: 'A4'
            },
            {
                extend: 'print',
                title: 'Data Tahun Ajaran'
            }
        ]
    });

    $('.dataTables_filter').remove();
    $('#custom-search').html(`
        <div class="input-group input-group-sm justify-content-end" style="max-width: 280px; margin-left: auto;">
            <input type="text" id="searchBox" class="form-control bg-dark border-secondary text-white" placeholder="🔍 Cari tahun ajaran...">
            <div class="input-group-append">
                <span class="input-group-text bg-secondary border-secondary text-white"><i class="fas fa-search"></i></span>
            </div>
        </div>
    `);

    $('#searchBox').on('keyup', function () {
        table.search(this.value).draw();
    });
});

function playSound(id) {
    const s = document.getElementById(id);
    if (s) {
        s.currentTime = 0;
        s.play();
    }
}

function confirmEdit(id) {
    playSound('sound-click');
    Swal.fire({
        title: 'Edit Tahun Ajaran?',
        text: 'Apakah Anda yakin ingin mengedit data ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, Edit',
        cancelButtonText: 'Batal'
    }).then((r) => {
        if (r.isConfirmed) {
            window.location.href = 'main.php?page=edit_tahun_ajaran&id=' + encodeURIComponent(id);
        }
    });
}

function confirmHapus(id) {
    playSound('sound-click');
    Swal.fire({
        title: 'Yakin ingin menghapus tahun ajaran ini?',
        text: 'Tindakan ini tidak bisa dibatalkan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Menghapus...',
                html: 'Silakan tunggu sebentar.',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: 'main.php?page=tahun_ajaran&hapus=' + encodeURIComponent(id),
                method: 'GET',
                success: function () {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Data berhasil dihapus.',
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat menghapus data.',
                        timer: 2500,
                        showConfirmButton: false
                    });
                }
            });
        }
    });
}

function previewTahunAjaran(data) {
    playSound('sound-click');
    Swal.fire({
        title: `<i class="fas fa-calendar-alt text-info"></i> ${data.tahun_masehi}`,
        html: `
            <style>
                .swal2-table-preview td {
                    padding: 8px 12px;
                    vertical-align: top;
                }
                .swal2-table-preview th {
                    padding: 8px 20px 8px 0;
                    text-align: left;
                    width: 120px;
                }
            </style>
            <table class="table table-sm text-white swal2-table-preview">
                <tr><th>Tahun Hijriyah</th><td>${data.tahun_hijriyah}</td></tr>
                <tr><th>Tahun Masehi</th><td>${data.tahun_masehi}</td></tr>
                <tr><th>Status</th><td>${data.status}</td></tr>
            </table>
        `,
        background: '#2c2f4a',
        confirmButtonColor: '#3085d6',
        confirmButtonText: 'Tutup'
    });
}

// Aksi untuk mengaktifkan tahun ajaran
$(document).on('click', '.aktifkan-btn', function() {
    playSound('sound-click');
    const id = $(this).data('id');
    const currentRow = $(this).closest('tr');

    Swal.fire({
        title: 'Aktifkan Tahun Ajaran?',
        text: 'Anda yakin ingin mengaktifkan tahun ajaran ini? Tahun ajaran lain akan dinonaktifkan.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Aktifkan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            Swal.fire({
                title: 'Memproses...',
                html: 'Silakan tunggu sebentar.',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            $.ajax({
                url: '../pages/aksi_tahun_ajaran.php',
                method: 'POST',
                data: {
                    action: 'aktifkan',
                    id: id
                },
                success: function(response) {
                    // Berhasil di server, sekarang update tampilan
                    if (response.status === 'success') {
                        playSound('sound-success');
                        
                        // Cari semua baris dengan status 'Aktif' dan ubah menjadi 'Non Aktif'
                        $('.status-cell').each(function() {
                            const currentHtml = $(this).html();
                            if (currentHtml.includes('badge-success')) {
                                $(this).html(`
                                    <button class="btn btn-secondary btn-sm aktifkan-btn" data-id="${$(this).closest('tr').data('id')}" title="Aktifkan Tahun Ajaran Ini">
                                        <i class="fas fa-check"></i> Non Aktif
                                    </button>
                                `);
                            }
                        });

                        // Ubah status baris saat ini menjadi 'Aktif'
                        currentRow.find('.status-cell').html(`
                            <span class="badge badge-success px-3 py-2" style="font-size: 1rem;">Aktif</span>
                        `);

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Tahun ajaran berhasil diaktifkan.',
                            timer: 2000,
                            showConfirmButton: false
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
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan: ' + xhr.responseText,
                        timer: 2500,
                        showConfirmButton: false
                    });
                }
            });
        }
    });
});

<?php if (isset($_GET['sukses']) && $_GET['sukses'] == 1): ?>
    playSound('sound-success');
    Swal.fire({
        title: 'Berhasil!',
        text: 'Data tahun ajaran berhasil disimpan.',
        icon: 'success',
        timer: 2000,
        showConfirmButton: false
    });
<?php endif; ?>
</script>