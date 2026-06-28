<?php
// functions.php - Kumpulan fungsi helper

/**
 * Fungsi 1: Sanitasi input dari user untuk mencegah XSS
 */
function sanitasiInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Fungsi 2: Menampilkan badge warna sesuai genre buku
 */
function getBadgeGenre($genre) {
    $genre_lower = strtolower($genre);
    $class = 'badge-default';
    if ($genre_lower === 'novel')        $class = 'badge-novel';
    elseif ($genre_lower === 'self-help') $class = 'badge-selfhelp';
    elseif ($genre_lower === 'sains')    $class = 'badge-sains';
    elseif ($genre_lower === 'sejarah')  $class = 'badge-sejarah';
    elseif ($genre_lower === 'fantasi')  $class = 'badge-fantasi';

    return "<span class='badge {$class}'>" . htmlspecialchars($genre) . "</span>";
}

/**
 * Fungsi 3: Format stok dengan warna (merah jika < 5)
 */
function formatStok($stok) {
    if ($stok < 5) {
        return "<span class='stok-low'>⚠ {$stok}</span>";
    }
    return "<span class='stok-ok'>{$stok}</span>";
}

/**
 * Fungsi 4: Hitung total stok semua buku
 */
function getTotalStok($conn) {
    $result = mysqli_query($conn, "SELECT SUM(stok) AS total FROM buku");
    $row = mysqli_fetch_assoc($result);
    return $row['total'] ?? 0;
}

/**
 * Fungsi 5: Redirect ke halaman lain
 */
function redirect($url) {
    header("Location: {$url}");
    exit();
}
?>
