<?php
// index.php - Halaman Beranda

require 'koneksi.php';
require 'functions.php';

$page_title = 'Beranda';
require 'header.php';

// Hitung statistik
$total_buku    = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM buku"))['n'];
$total_stok    = getTotalStok($conn);
$total_genre   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT genre) AS n FROM buku"))['n'];
$stok_rendah   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS n FROM buku WHERE stok < 5"))['n'];

// 5 buku terbaru
$query_terbaru = mysqli_query($conn, "SELECT * FROM buku ORDER BY created_at DESC LIMIT 5");
?>

<div class="container">

    <!-- HERO SECTION -->
    <div class="hero">
        <div class="hero-icon">📚</div>
        <div>
            <h1>Sistem Pendataan Buku</h1>
            <p>Kelola koleksi buku perpustakaan dengan mudah. Tambah, lihat, edit, dan hapus data buku secara efisien dalam satu sistem.</p>
            <a href="tambah.php" class="btn">➕ Tambah Buku Baru</a>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_buku; ?></div>
            <div class="stat-label">Total Judul Buku</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_stok; ?></div>
            <div class="stat-label">Total Stok Tersedia</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $total_genre; ?></div>
            <div class="stat-label">Kategori Genre</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stok_rendah; ?></div>
            <div class="stat-label">Stok Hampir Habis</div>
        </div>
    </div>

    <!-- BUKU TERBARU -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">📖 Buku Terbaru Ditambahkan</h2>
            <a href="daftar.php" class="btn btn-primary btn-sm">Lihat Semua</a>
        </div>

        <?php if (mysqli_num_rows($query_terbaru) > 0): ?>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Genre</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    while ($buku = mysqli_fetch_assoc($query_terbaru)): 
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($buku['judul']); ?></strong></td>
                        <td><?php echo htmlspecialchars($buku['pengarang']); ?></td>
                        <td><?php echo getBadgeGenre($buku['genre']); ?></td>
                        <td><?php echo formatStok($buku['stok']); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $buku['id']; ?>" class="btn btn-warning btn-sm">✏ Edit</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
            <p class="no-data">Belum ada data buku. <a href="tambah.php">Tambah sekarang</a></p>
        <?php endif; ?>
    </div>

    <!-- PERINGATAN STOK RENDAH -->
    <?php if ($stok_rendah > 0):
        $query_rendah = mysqli_query($conn, "SELECT * FROM buku WHERE stok < 5 ORDER BY stok ASC");
    ?>
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">⚠ Peringatan: Stok Hampir Habis</h2>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr><th>Judul</th><th>Pengarang</th><th>Stok</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    <?php while ($b = mysqli_fetch_assoc($query_rendah)): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($b['judul']); ?></td>
                        <td><?php echo htmlspecialchars($b['pengarang']); ?></td>
                        <td><?php echo formatStok($b['stok']); ?></td>
                        <td><a href="edit.php?id=<?php echo $b['id']; ?>" class="btn btn-warning btn-sm">✏ Edit Stok</a></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>

</div>

<?php
mysqli_close($conn);
require 'footer.php';
?>
