<?php
// edit.php - Halaman Edit Buku (Update)

require 'koneksi.php';
require 'functions.php';

$page_title = 'Edit Buku';
$errors     = [];

// Percabangan: cek apakah ID dikirim
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirect('daftar.php');
}

$id = (int) $_GET['id'];

// Ambil data buku berdasarkan ID
$result = mysqli_query($conn, "SELECT * FROM buku WHERE id = $id");

// Percabangan: cek apakah data ada
if (mysqli_num_rows($result) === 0) {
    redirect('daftar.php');
}

$buku = mysqli_fetch_assoc($result);

// Proses form POST (Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $judul        = sanitasiInput($_POST['judul'] ?? '');
    $pengarang    = sanitasiInput($_POST['pengarang'] ?? '');
    $penerbit     = sanitasiInput($_POST['penerbit'] ?? '');
    $tahun_terbit = (int) ($_POST['tahun_terbit'] ?? date('Y'));
    $genre        = sanitasiInput($_POST['genre'] ?? '');
    $stok         = (int) ($_POST['stok'] ?? 0);

    // Validasi
    if (empty($judul))         $errors[] = 'Judul buku wajib diisi.';
    if (empty($pengarang))     $errors[] = 'Nama pengarang wajib diisi.';
    if (empty($penerbit))      $errors[] = 'Nama penerbit wajib diisi.';
    if ($tahun_terbit < 1900 || $tahun_terbit > (int)date('Y')) $errors[] = 'Tahun terbit tidak valid.';
    if (empty($genre))         $errors[] = 'Genre wajib dipilih.';
    if ($stok < 0)             $errors[] = 'Stok tidak boleh negatif.';

    if (empty($errors)) {
        $j  = mysqli_real_escape_string($conn, $judul);
        $p  = mysqli_real_escape_string($conn, $pengarang);
        $pb = mysqli_real_escape_string($conn, $penerbit);
        $g  = mysqli_real_escape_string($conn, $genre);

        $sql = "UPDATE buku SET
                    judul        = '{$j}',
                    pengarang    = '{$p}',
                    penerbit     = '{$pb}',
                    tahun_terbit = {$tahun_terbit},
                    genre        = '{$g}',
                    stok         = {$stok}
                WHERE id = {$id}";

        if (mysqli_query($conn, $sql)) {
            redirect('daftar.php?pesan=edit_sukses');
        } else {
            $errors[] = 'Gagal memperbarui data: ' . mysqli_error($conn);
        }
    } else {
        // Tampilkan ulang dengan input yang sudah diisi user
        $buku['judul']        = $_POST['judul'];
        $buku['pengarang']    = $_POST['pengarang'];
        $buku['penerbit']     = $_POST['penerbit'];
        $buku['tahun_terbit'] = $_POST['tahun_terbit'];
        $buku['genre']        = $_POST['genre'];
        $buku['stok']         = $_POST['stok'];
    }
}

$genre_list = ['Novel', 'Self-Help', 'Sains', 'Sejarah', 'Fantasi', 'Biografi', 'Teknologi', 'Agama', 'Komik', 'Lainnya'];

require 'header.php';
?>

<div class="container">
    <h1 class="page-title">✏ Edit Data Buku</h1>
    <p class="page-subtitle">Perbarui informasi buku yang sudah ada dalam sistem.</p>

    <!-- ERROR -->
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <strong>⚠ Terdapat kesalahan:</strong>
            <ul style="margin:8px 0 0 18px;">
                <?php foreach ($errors as $err): ?>
                    <li><?php echo $err; ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="card">
        <div style="margin-bottom:18px; padding:12px 16px; background:#f5f9ff; border-radius:8px; border-left:4px solid #2d6a9f;">
            <small style="color:#666;">Mengedit buku:</small><br>
            <strong><?php echo htmlspecialchars($buku['judul']); ?></strong>
        </div>

        <form method="POST" action="edit.php?id=<?php echo $id; ?>">

            <div class="form-row">
                <div class="form-group">
                    <label for="judul">📖 Judul Buku <span style="color:red">*</span></label>
                    <input type="text" id="judul" name="judul"
                           value="<?php echo htmlspecialchars($buku['judul']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="pengarang">✍ Pengarang <span style="color:red">*</span></label>
                    <input type="text" id="pengarang" name="pengarang"
                           value="<?php echo htmlspecialchars($buku['pengarang']); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="penerbit">🏢 Penerbit <span style="color:red">*</span></label>
                    <input type="text" id="penerbit" name="penerbit"
                           value="<?php echo htmlspecialchars($buku['penerbit']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="tahun_terbit">📅 Tahun Terbit <span style="color:red">*</span></label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit"
                           min="1900" max="<?php echo date('Y'); ?>"
                           value="<?php echo $buku['tahun_terbit']; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="genre">🏷 Genre <span style="color:red">*</span></label>
                    <select id="genre" name="genre" required>
                        <option value="">-- Pilih Genre --</option>
                        <?php foreach ($genre_list as $g):
                            $sel = ($buku['genre'] === $g) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $g; ?>" <?php echo $sel; ?>><?php echo $g; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="stok">📦 Stok <span style="color:red">*</span></label>
                    <input type="number" id="stok" name="stok"
                           min="0" value="<?php echo $buku['stok']; ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                <a href="daftar.php" class="btn btn-secondary">✖ Batal</a>
                <a href="daftar.php?hapus=<?php echo $id; ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Yakin ingin menghapus buku ini?')"
                   style="margin-left:auto;">🗑 Hapus Buku</a>
            </div>
        </form>
    </div>
</div>

<?php
mysqli_close($conn);
require 'footer.php';
?>
