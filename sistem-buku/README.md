# 📚 Sistem Pendataan Buku

**UAS Pemrograman Web — 2525/2526 Genap**

---

## 👤 Identitas

| | |
|---|---|
| **Nama** | [Nama Mahasiswa] |
| **NIM** | [NIM Mahasiswa] |
| **Judul Aplikasi** | Sistem Pendataan Buku |
| **Mata Kuliah** | Pemrograman Web |

---

## 📝 Deskripsi Singkat

Sistem Pendataan Buku adalah aplikasi web berbasis PHP Native dan MySQL yang memungkinkan pengelolaan koleksi buku secara digital. Fitur utama meliputi:

- ✅ Menambah data buku baru
- ✅ Menampilkan daftar seluruh buku
- ✅ Mencari buku berdasarkan judul/pengarang/genre
- ✅ Filter buku berdasarkan genre
- ✅ Mengedit informasi buku
- ✅ Menghapus data buku
- ✅ Peringatan otomatis untuk stok hampir habis (< 5)
- ✅ Dashboard statistik koleksi

---

## 🗂 Struktur Database

**Database:** `db_buku`

**Tabel:** `buku`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id` | INT AUTO_INCREMENT | Primary Key |
| `judul` | VARCHAR(255) | Judul buku |
| `pengarang` | VARCHAR(150) | Nama pengarang |
| `penerbit` | VARCHAR(150) | Nama penerbit |
| `tahun_terbit` | YEAR | Tahun penerbitan |
| `genre` | VARCHAR(100) | Kategori/genre buku |
| `stok` | INT | Jumlah stok tersedia |
| `created_at` | TIMESTAMP | Waktu data ditambahkan |

---

## 📁 Struktur File

```
UAS-PWEB-NIM/
│
├── index.php          # Beranda / Dashboard
├── daftar.php         # Daftar Buku (Read + Search + Delete)
├── tambah.php         # Tambah Buku (Create)
├── edit.php           # Edit Buku (Update)
├── hapus.php          # Proses Hapus (Delete)
├── koneksi.php        # Koneksi database
├── functions.php      # Fungsi-fungsi helper
├── header.php         # Komponen header/navbar (include)
├── footer.php         # Komponen footer (include)
├── database.sql       # File SQL untuk import database
│
├── css/
│   └── style.css      # CSS Eksternal
│
├── assets/            # Aset tambahan
├── img/               # Screenshot aplikasi
└── README.md          # Dokumentasi ini
```

---

## ⚙ Cara Menjalankan Aplikasi

### Prasyarat
- XAMPP / Laragon / WAMP (PHP 7.4+ dan MySQL)
- Web browser modern

### Langkah-langkah

**1. Clone repository**
```bash
git clone https://github.com/[username]/UAS-PWEB-2526G-[NIM].git
```

**2. Pindahkan ke folder htdocs**
```
Salin folder project ke: C:/xampp/htdocs/sistem-buku/
```

**3. Import database**
- Buka phpMyAdmin di `http://localhost/phpmyadmin`
- Buat database baru: `db_buku`
- Klik **Import** → pilih file `database.sql` → klik **Go**

**4. Konfigurasi koneksi (jika perlu)**

Edit file `koneksi.php` sesuai konfigurasi lokal:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // sesuaikan username MySQL
define('DB_PASS', '');          // sesuaikan password MySQL
define('DB_NAME', 'db_buku');
```

**5. Akses aplikasi**
```
http://localhost/sistem-buku/
```

---

## 📸 Screenshot Aplikasi

*(Tambahkan screenshot ke folder `/img/` dan tampilkan di sini)*

| Halaman | Screenshot |
|---------|-----------|
| Beranda | ![Beranda](img/beranda.png) |
| Daftar Buku | ![Daftar](img/daftar.png) |
| Tambah Buku | ![Tambah](img/tambah.png) |
| Edit Buku | ![Edit](img/edit.png) |

---

## 🤖 Pernyataan Penggunaan GenAI

Proyek ini dikembangkan dengan bantuan **Claude AI (Anthropic)** sebagai alat bantu pembuatan kode (GenAI).

---

## 📋 Fitur PHP yang Diimplementasikan

| Fitur | File |
|-------|------|
| Variabel | Semua file |
| Percabangan (if/else) | tambah.php, edit.php, daftar.php, hapus.php |
| Perulangan (while/foreach) | daftar.php, index.php, tambah.php |
| Function (5 fungsi) | functions.php |
| include / require | Semua halaman (header.php, footer.php) |
| Form Processing GET | daftar.php (pencarian & filter) |
| Form Processing POST | tambah.php, edit.php |
| CRUD | Create (tambah.php), Read (daftar.php, index.php), Update (edit.php), Delete (hapus.php / daftar.php) |
