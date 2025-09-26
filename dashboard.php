<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['user']['nama'];
$level = $_SESSION['user']['level'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Madrasah Al-Munir</title>
</head>
<body>
    <h1>Selamat datang, <?= htmlspecialchars($nama) ?>!</h1>
    <p>Level Anda: <?= htmlspecialchars($level) ?></p>
    <a href="logout.php">Logout</a>
</body>
</html>
