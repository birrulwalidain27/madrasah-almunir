<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include '../config/koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: ../login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["file_import"])) {
    $fileName = $_FILES['file_import']['name'];
    $fileTmpName = $_FILES['file_import']['tmp_name'];
    $fileError = $_FILES['file_import']['error'];
    $fileType = $_FILES['file_import']['type'];
    
    // Validasi file
    $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedExt = array('csv');

    if (in_array($fileExt, $allowedExt) && $fileError === 0) {
        $handle = fopen($fileTmpName, "r");
        
        // Lewati baris header jika ada
        fgetcsv($handle); 

        // Siapkan prepared statement untuk keamanan
        $stmt = $koneksi->prepare("INSERT INTO santri (nissantri, nmsantri, jk_santri, idKelas, statussantri) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssis", $nissantri, $nmsantri, $jk_santri, $idKelas, $statussantri);
        
        $insertedCount = 0;
        $failedCount = 0;

        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            // Asumsi urutan kolom di CSV: NISN, Nama, JK, Nama_Kelas, Status
            $nissantri = $data[0];
            $nmsantri = $data[1];
            $jk_santri = $data[2];
            $namaKelasCSV = $data[3];
            $statussantri = $data[4];

            // Cari id_kelas dari nama kelas
            $kelasResult = mysqli_query($koneksi, "SELECT id_kelas FROM kelas WHERE nama_kelas = '$namaKelasCSV'");
            $kelasRow = mysqli_fetch_assoc($kelasResult);
            $idKelas = $kelasRow ? $kelasRow['id_kelas'] : NULL;

            // Pastikan NISN unik
            $nisnCheck = mysqli_query($koneksi, "SELECT nissantri FROM santri WHERE nissantri = '$nissantri'");

            if ($idKelas !== NULL && mysqli_num_rows($nisnCheck) === 0) {
                // Eksekusi prepared statement
                if ($stmt->execute()) {
                    $insertedCount++;
                } else {
                    $failedCount++;
                }
            } else {
                $failedCount++;
            }
        }

        fclose($handle);
        $stmt->close();
        
        $message = "Proses import selesai. Berhasil: $insertedCount, Gagal: $failedCount.";
        header("Location: ../main.php?page=data_santri&import_status=success&message=" . urlencode($message));
        exit;

    } else {
        $message = "Gagal mengunggah file. Pastikan format file adalah .csv dan tidak ada error.";
        header("Location: ../main.php?page=data_santri&import_status=error&message=" . urlencode($message));
        exit;
    }
} else {
    header("Location: ../main.php?page=data_santri");
    exit;
}
?>