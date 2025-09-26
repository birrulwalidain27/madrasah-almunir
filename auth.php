<?php
session_start();
if (!isset($_SESSION['user'])) {
    // Jika akses dari dalam folder layouts atau pages, arahkan ke root login.php
    $base = (strpos($_SERVER['PHP_SELF'], 'layouts/') !== false || strpos($_SERVER['PHP_SELF'], 'pages/') !== false) ? '../' : '';
    header("Location: " . $base . "login.php");
    exit;
}
?>
