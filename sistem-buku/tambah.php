<?php
// tambah.php - Halaman Tambah Buku (Create)

require 'koneksi.php';
require 'functions.php';

$page_title = 'Tambah Buku';
$errors     = [];
$data       = ['judul' => '', 'pengarang' => '', 'penerbit' => '', 'tahun_terbit' => date('Y'), 'genre' => '', 'stok' => ''];

// Proses form POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Ambil & sanitasi input
    $judul        = sanitasiInput($_POST['judul'] ?? '');
    $pengarang    = sanitasiInput($_POST['pengarang'] ?? '');
    $penerbit     = sanitasiInput($_POST['penerbit'] ?? '');
    $tahun_terbit = (int) ($_POST['tahun_terbit'] ?? date('Y'));
    $genre        = sanitasiInput($_POST['genre'] ?? '');
    $stok         = (int) ($_POST['stok'] ?? 0);

    $data = compact('judul', 'pengarang', 'penerbit', 'tahun_terbit', 'genre', 'stok');

    // Percabangan: Validasi input
    if (empty($judul))         $errors[] = 'Judul buku wajib diisi.';
    if (empty($pengarang))     $errors[] = 'Nama pengarang wajib diisi.';
    if (empty($penerbit))      $errors[] = 'Nama penerbit wajib diisi.';
    if ($tahun_terbit < 1900 || $tahun_terbit > (int)date('Y')) $errors[] = 'Tahun terbit tidak valid.';
    if (empty($genre))         $errors[] = 'Genre wajib dipilih.';
    if ($stok < 0)             $errors[] = 'Stok tidak boleh negatif.';

    // Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        $j  = mysqli_real_escape_string($conn, $judul);
        $p  = mysqli_real_escape_string($conn, $pengarang);
        $pb = mysqli_real_escape_string($conn, $penerbit);
        $g  = mysqli_real_escape_string($conn, $genre);

        $sql = "INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, genre, stok)
                VALUES ('{$j}', '{$p}', '{$pb}', {$tahun_terbit}, '{$g}', {$stok})";

        if (mysqli_query($conn, $sql)) {
            redirect('daftar.php?pesan=tambah_sukses');
        } else {
            $errors[] = 'Gagal menyimpan data: ' . mysqli_error($conn);
        }
    }
}

$genre_list = ['Novel', 'Self-Help', 'Sains', 'Sejarah', 'Fantasi', 'Biografi', 'Teknologi', 'Agama', 'Komik', 'Lainnya'];

require 'header.php';
?>

<div class="container">
    <h1 class="page-title">➕ Tambah Buku Baru</h1>
    <p class="page-subtitle">Isi form di bawah untuk menambahkan buku ke dalam sistem.</p>

    <!-- TAMPILKAN ERROR JIKA ADA -->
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
        <form method="POST" action="tambah.php">

            <div class="form-row">
                <div class="form-group">
                    <label for="judul">📖 Judul Buku <span style="color:red">*</span></label>
                    <input type="text" id="judul" name="judul"
                           placeholder="Contoh: Laskar Pelangi"
                           value="<?php echo htmlspecialchars($data['judul']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="pengarang">✍ Pengarang <span style="color:red">*</span></label>
                    <input type="text" id="pengarang" name="pengarang"
                           placeholder="Contoh: Andrea Hirata"
                           value="<?php echo htmlspecialchars($data['pengarang']); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="penerbit">🏢 Penerbit <span style="color:red">*</span></label>
                    <input type="text" id="penerbit" name="penerbit"
                           placeholder="Contoh: Gramedia"
                           value="<?php echo htmlspecialchars($data['penerbit']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="tahun_terbit">📅 Tahun Terbit <span style="color:red">*</span></label>
                    <input type="number" id="tahun_terbit" name="tahun_terbit"
                           min="1900" max="<?php echo date('Y'); ?>"
                           value="<?php echo $data['tahun_terbit']; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="genre">🏷 Genre <span style="color:red">*</span></label>
                    <select id="genre" name="genre" required>
                        <option value="">-- Pilih Genre --</option>
                        <?php
                        // Perulangan pilihan genre
                        foreach ($genre_list as $g):
                            $sel = ($data['genre'] === $g) ? 'selected' : '';
                        ?>
                            <option value="<?php echo $g; ?>" <?php echo $sel; ?>><?php echo $g; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="stok">📦 Stok <span style="color:red">*</span></label>
                    <input type="number" id="stok" name="stok"
                           min="0" placeholder="Contoh: 10"
                           value="<?php echo $data['stok']; ?>" required>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-success">💾 Simpan Buku</button>
                <a href="daftar.php" class="btn btn-secondary">✖ Batal</a>
            </div>
        </form>
    </div>
</div>

<?php
mysqli_close($conn);
require 'footer.php';
?>
