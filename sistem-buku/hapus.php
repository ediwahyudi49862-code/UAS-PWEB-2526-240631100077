<?php
// hapus.php - Proses Hapus Buku (Delete)
// Fungsi hapus langsung diproses dan redirect ke daftar

require 'koneksi.php';
require 'functions.php';

// Percabangan: pastikan ID valid
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];

    if ($id > 0) {
        $query = mysqli_query($conn, "DELETE FROM buku WHERE id = $id");
        if ($query) {
            redirect('daftar.php?pesan=hapus_sukses');
        } else {
            redirect('daftar.php?pesan=hapus_gagal');
        }
    } else {
        redirect('daftar.php');
    }
} else {
    redirect('daftar.php');
}

mysqli_close($conn);
?>
