<?php
// header.php - Komponen header & navbar (dipakai dengan include/require)

// Tentukan halaman aktif untuk highlight navbar
$current_page = basename($_SERVER['PHP_SELF']);

function isActive($page) {
    global $current_page;
    return ($current_page === $page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - ' : ''; ?>Sistem Pendataan Buku</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <a href="index.php" class="nav-brand">📚 Sistem <span>Pendataan Buku</span></a>
    <ul class="nav-links">
        <li><a href="index.php" class="<?php echo isActive('index.php'); ?>">🏠 Beranda</a></li>
        <li><a href="daftar.php" class="<?php echo isActive('daftar.php'); ?>">📋 Daftar Buku</a></li>
        <li><a href="tambah.php" class="<?php echo isActive('tambah.php'); ?>">➕ Tambah Buku</a></li>
    </ul>
</nav>
