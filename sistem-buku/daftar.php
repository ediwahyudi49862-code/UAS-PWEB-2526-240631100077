<?php
// daftar.php - Halaman Daftar Buku (Read + Search + Delete)

require 'koneksi.php';
require 'functions.php';

$page_title = 'Daftar Buku';

// Proses HAPUS (Delete)
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    // Percabangan: pastikan ID valid
    if ($id > 0) {
        $query_hapus = mysqli_query($conn, "DELETE FROM buku WHERE id = $id");
        if ($query_hapus) {
            redirect('daftar.php?pesan=hapus_sukses');
        } else {
            redirect('daftar.php?pesan=hapus_gagal');
        }
    }
}

// Pencarian dengan GET
$keyword = '';
$where   = '';
if (isset($_GET['cari']) && !empty($_GET['cari'])) {
    $keyword = sanitasiInput($_GET['cari']);
    $kw      = mysqli_real_escape_string($conn, $keyword);
    $where   = "WHERE judul LIKE '%{$kw}%' OR pengarang LIKE '%{$kw}%' OR genre LIKE '%{$kw}%'";
}

// Filter genre
$filter_genre = '';
if (isset($_GET['genre']) && !empty($_GET['genre'])) {
    $fg = mysqli_real_escape_string($conn, $_GET['genre']);
    $filter_genre = !empty($where) ? " AND genre = '{$fg}'" : "WHERE genre = '{$fg}'";
}

$query  = mysqli_query($conn, "SELECT * FROM buku {$where}{$filter_genre} ORDER BY judul ASC");
$total  = mysqli_num_rows($query);

// Ambil semua genre untuk filter dropdown
$all_genre = mysqli_query($conn, "SELECT DISTINCT genre FROM buku ORDER BY genre ASC");

require 'header.php';
?>

<div class="container">
    <h1 class="page-title">📋 Daftar Buku</h1>
    <p class="page-subtitle">Menampilkan seluruh koleksi buku yang tersedia dalam sistem.</p>

    <!-- PESAN NOTIFIKASI -->
    <?php if (isset($_GET['pesan'])): ?>
        <?php if ($_GET['pesan'] === 'hapus_sukses'): ?>
            <div class="alert alert-success">✅ Buku berhasil dihapus dari sistem.</div>
        <?php elseif ($_GET['pesan'] === 'hapus_gagal'): ?>
            <div class="alert alert-danger">❌ Gagal menghapus buku. Silakan coba lagi.</div>
        <?php elseif ($_GET['pesan'] === 'tambah_sukses'): ?>
            <div class="alert alert-success">✅ Buku baru berhasil ditambahkan.</div>
        <?php elseif ($_GET['pesan'] === 'edit_sukses'): ?>
            <div class="alert alert-success">✅ Data buku berhasil diperbarui.</div>
        <?php endif; ?>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <span class="card-title">📚 Total: <?php echo $total; ?> buku</span>
            <a href="tambah.php" class="btn btn-success btn-sm">➕ Tambah Buku</a>
        </div>

        <!-- FORM PENCARIAN & FILTER (GET) -->
        <form method="GET" action="daftar.php">
            <div class="search-bar">
                <input type="text" name="cari" placeholder="🔍 Cari judul, pengarang, atau genre..." value="<?php echo htmlspecialchars($keyword); ?>">
                <select name="genre" style="padding:10px 14px; border:1.5px solid #d0dde9; border-radius:8px; font-family:inherit; font-size:0.92rem; background:#fafcff;">
                    <option value="">-- Semua Genre --</option>
                    <?php
                    // Perulangan untuk dropdown genre
                    while ($g = mysqli_fetch_assoc($all_genre)):
                        $selected = (isset($_GET['genre']) && $_GET['genre'] === $g['genre']) ? 'selected' : '';
                    ?>
                        <option value="<?php echo htmlspecialchars($g['genre']); ?>" <?php echo $selected; ?>>
                            <?php echo htmlspecialchars($g['genre']); ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn btn-primary">Cari</button>
                <a href="daftar.php" class="btn btn-secondary">Reset</a>
            </div>
        </form>

        <!-- TABEL DATA BUKU -->
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun</th>
                        <th>Genre</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($query) > 0):
                        $no = 1;
                        // Perulangan menampilkan data
                        while ($buku = mysqli_fetch_assoc($query)):
                    ?>
                    <tr>
                        <td><?php echo $no++; ?></td>
                        <td><strong><?php echo htmlspecialchars($buku['judul']); ?></strong></td>
                        <td><?php echo htmlspecialchars($buku['pengarang']); ?></td>
                        <td><?php echo htmlspecialchars($buku['penerbit']); ?></td>
                        <td><?php echo $buku['tahun_terbit']; ?></td>
                        <td><?php echo getBadgeGenre($buku['genre']); ?></td>
                        <td><?php echo formatStok($buku['stok']); ?></td>
                        <td>
                            <a href="edit.php?id=<?php echo $buku['id']; ?>" class="btn btn-warning btn-sm">✏</a>
                            <a href="daftar.php?hapus=<?php echo $buku['id']; ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus buku \"<?php echo htmlspecialchars(addslashes($buku['judul'])); ?>\"?')">🗑</a>
                        </td>
                    </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                    <tr>
                        <td colspan="8" class="no-data">
                            <?php echo !empty($keyword) ? "🔍 Tidak ada hasil untuk \"<strong>" . htmlspecialchars($keyword) . "</strong>\"" : "Belum ada data buku."; ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php
mysqli_close($conn);
require 'footer.php';
?>
