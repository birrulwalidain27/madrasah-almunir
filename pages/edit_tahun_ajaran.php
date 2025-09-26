<div class="modal fade" id="modalEdit<?php echo $row['id']; ?>">
    <div class="modal-dialog">
        <div class="modal-content bg-dark">
            <div class="modal-header">
                <h4 class="modal-title">Edit Tahun Ajaran</h4>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                    <div class="form-group">
                        <label>Tahun Hijriyah</label>
                        <input type="text" name="tahun_hijriyah" value="<?php echo $row['tahun_hijriyah']; ?>" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Tahun Masehi</label>
                        <input type="text" name="tahun_masehi" value="<?php echo $row['tahun_masehi']; ?>" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer justify-content-between">
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $hijriyah = $_POST['tahun_hijriyah'];
    $masehi = $_POST['tahun_masehi'];

    mysqli_query($koneksi, "UPDATE tahun_ajaran SET tahun_hijriyah='$hijriyah', tahun_masehi='$masehi' WHERE id='$id'");
    echo "<script>Swal.fire('Berhasil','Data diperbarui','success').then(()=>location.reload());</script>";
}
?>
