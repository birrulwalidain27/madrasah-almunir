<?php
include '../config/koneksi.php';
if (!isset($_SESSION['user'])) {
    session_start();
    if (!isset($_SESSION['user'])) {
        header("Location: ../login.php");
        exit;
    }
}

// Proses hapus
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $hapus = mysqli_query($koneksi, "DELETE FROM kelas WHERE id_kelas = '$id'");
    if ($hapus) {
        echo "<script>window.location.href = '../layouts/main.php?page=data_kelas&status=berhasil';</script>";
        exit;
    } else {
        header("Location: ../layouts/main.php?page=data_kelas&status=gagal");
        exit;
    }
}

$status = $_GET['status'] ?? '';
$data = mysqli_query($conn, "
  SELECT * FROM kelas
  ORDER BY 
    CASE 
      WHEN nama_kelas LIKE '%TPQ' THEN 1
      WHEN nama_kelas LIKE '%MDS' THEN 2
      ELSE 3
    END,
    CAST(SUBSTRING_INDEX(nama_kelas, ' ', 1) AS UNSIGNED)
");

?>

<audio id="sound-click" src="../assets/sounds/click.wav" preload="auto"></audio>
<audio id="sound-success" src="../assets/sounds/success.wav" preload="auto"></audio>

<?php if ($status === 'berhasil'): ?>
<script>
  document.getElementById('sound-success').play();
  Swal.fire({
    icon: 'success',
    title: 'Berhasil!',
    text: 'Data Kelas berhasil dihapus.',
    timer: 2000,
    showConfirmButton: false
  });
</script>
<?php elseif ($status === 'gagal'): ?>
<script>
  Swal.fire({
    icon: 'error',
    title: 'Gagal!',
    text: 'Terjadi kesalahan saat menghapus data.',
    timer: 2500,
    showConfirmButton: false
  });
</script>
<?php endif; ?>

<div class="card bg-dark text-white" style="border: 1px solid #444;">
  <div class="card-header bg-dark">
    <div class="row align-items-center">
      <div class="col-md-4 text-left">
        <a href="main.php?page=tambah_kelas" class="btn btn-success">
          <i class="fas fa-plus-circle"></i> Tambah Kelas
        </a>
      </div>
      <div class="col-md-4 offset-md-1 text-center">
        <h3 class="card-title text-uppercase text-warning font-weight-bold m-0" style="font-size: 2rem;">
          Data Kelas
        </h3>
      </div>
      <div class="col-md-3 text-right" id="custom-search"></div>
    </div>
  </div>

  <div class="table-responsive">
    <table id="tabelPengguna" class="table table-bordered table-hover table-dark">
      <thead class="thead-light text-center">
        <tr>
          <th class="text-center">No</th>
          <th class="text-center">Nama Kelas</th>
          <th class="text-center">Wali Kelas</th>
          <th class="text-center">Opsi</th>
        </tr>
      </thead>
      <tbody>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) { ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= htmlspecialchars($row['nama_kelas']) ?></td>
          <td><?= htmlspecialchars($row['wali_kelas']) ?></td>
          <td class="text-center">
            <button class="btn btn-sm btn-info mx-1" onclick='previewKelas(<?= json_encode($row) ?>)' data-toggle="tooltip" title="Preview"><i class="fas fa-eye"></i></button>
            <button onclick="confirmEdit(<?= $row['id_kelas'] ?>)" class="btn btn-sm btn-primary mx-1" data-toggle="tooltip" title="Edit"><i class="fas fa-edit"></i></button>
            <button onclick="confirmHapus(<?= $row['id_kelas'] ?>)" class="btn btn-sm btn-danger mx-1" data-toggle="tooltip" title="Hapus"><i class="fas fa-trash"></i></button>
          </td>
        </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>

<script>
  $(document).ready(function () {
    const table = $('#tabelKelas').DataTable({
      language: {
        search: "",
        searchPlaceholder: "Cari kelas..."
      },
      dom: 'Bfrtip',
      buttons: [
        { extend: 'excelHtml5', title: 'Data Kelas' },
        { extend: 'pdfHtml5', title: 'Data Kelas', orientation: 'landscape', pageSize: 'A4' },
        { extend: 'print', title: 'Data Kelas' }
      ]
    });

    $('.dataTables_filter').remove();

    $('#custom-search').html(`
      <div class="input-group input-group-sm" style="max-width: 280px; margin-left:auto;">
        <input type="text" id="searchBox" class="form-control bg-dark border-secondary text-white" placeholder="🔍 Cari kelas...">
        <div class="input-group-append">
          <span class="input-group-text bg-secondary border-secondary text-white"><i class="fas fa-search"></i></span>
        </div>
      </div>
    `);

    $('#searchBox').on('keyup', function () {
      table.search(this.value).draw();
    });

    $('[data-toggle="tooltip"]').tooltip();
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
      title: 'Edit Data Kelas?',
      text: 'Anda akan mengubah data kelas ini.',
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, Edit',
      cancelButtonText: 'Batal',
      confirmButtonColor: '#007bff',
      cancelButtonColor: '#6c757d'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = 'main.php?page=edit_kelas&id=' + id;
      }
    });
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
    }).then((r) => {
      if (r.isConfirmed) {
        window.location.href = 'main.php?page=data_kelas&hapus=' + id;
      }
    });
  }

  function previewKelas(k) {
    playSound('sound-click');
    Swal.fire({
      title: `<i class="fas fa-chalkboard text-info"></i> ${k.nama_kelas}`,
      html: `
        <table class="table text-white table-sm">
          <tr><th style="width:120px">Wali Kelas</th><td>${k.wali_kelas}</td></tr>
        </table>
      `,
      icon: 'info',
      background: '#2c2f4a',
      confirmButtonText: 'Tutup'
    });
  }
</script>
