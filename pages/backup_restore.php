<div class="card card-dark">
  <div class="card-header">
    <h3 class="card-title"><i class="fas fa-database"></i> Backup & Restore Database</h3>
  </div>
  <div class="card-body">
    <form action="../proses/backup_db.php" method="post">
      <button type="submit" class="btn btn-success mb-3">
        <i class="fas fa-download"></i> Backup Database
      </button>
    </form>
    <form action="../proses/restore_db.php" method="post" enctype="multipart/form-data">
      <div class="form-group">
        <label for="sql_file">Upload File SQL untuk Restore:</label>
        <input type="file" name="sql_file" class="form-control-file" accept=".sql" required>
      </div>
      <button type="submit" class="btn btn-primary">
        <i class="fas fa-upload"></i> Restore Database
      </button>
    </form>
  </div>
</div>
