<?php
// koneksi.php - File koneksi ke database MySQL

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'db_buku');

function getKoneksi() {
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if (!$conn) {
        die("<div style='color:red; padding:20px;'>
            <strong>Koneksi database gagal!</strong><br>
            Error: " . mysqli_connect_error() . "
        </div>");
    }
    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}

$conn = getKoneksi();
?>
