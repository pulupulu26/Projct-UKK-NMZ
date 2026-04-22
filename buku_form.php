<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$kategori = [];
$penulis = [];

$kategoriResult = $koneksi->query('SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori');
$penulisResult = $koneksi->query('SELECT id_penulis, nama_penulis FROM penulis ORDER BY nama_penulis');

if ($kategoriResult) {
    while ($row = $kategoriResult->fetch_assoc()) {
        $kategori[] = $row;
    }
}
if ($penulisResult) {
    while ($row = $penulisResult->fetch_assoc()) {
        $penulis[] = $row;
    }
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$book = [
    'judul' => '',
    'id_kategori' => '',
    'id_penulis' => '',
    'isbn' => '',
    'penerbit' => '',
    'tahun_terbit' => '',
    'jumlah' => '',
    'lokasi' => ''
];

if ($id > 0) {
    $stmt = $koneksi->prepare('SELECT * FROM buku WHERE id_buku = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $book = $result->fetch_assoc();
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = $koneksi->real_escape_string(trim($_POST['judul']));
    $id_kategori = intval($_POST['id_kategori']);
    $id_penulis = intval($_POST['id_penulis']);
    $isbn = $koneksi->real_escape_string(trim($_POST['isbn']));
    $penerbit = $koneksi->real_escape_string(trim($_POST['penerbit']));
    $tahun_terbit = intval($_POST['tahun_terbit']);
    $jumlah = intval($_POST['jumlah']);
    $lokasi = $koneksi->real_escape_string(trim($_POST['lokasi']));

    if ($judul === '' || $id_kategori === 0) {
        $error = 'Judul dan kategori harus diisi.';
    } else {
        if (!empty($_POST['id_buku'])) {
            $id_buku = intval($_POST['id_buku']);
            $stmt = $koneksi->prepare('UPDATE buku SET judul = ?, id_kategori = ?, id_penulis = ?, isbn = ?, penerbit = ?, tahun_terbit = ?, jumlah = ?, lokasi = ? WHERE id_buku = ?');
            $stmt->bind_param('siissiiii', $judul, $id_kategori, $id_penulis, $isbn, $penerbit, $tahun_terbit, $jumlah, $lokasi, $id_buku);
            $stmt->execute();
            header('Location: buku.php');
            exit;
        } else {
            $stmt = $koneksi->prepare('INSERT INTO buku (judul, id_kategori, id_penulis, isbn, penerbit, tahun_terbit, jumlah, lokasi) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('siissiii', $judul, $id_kategori, $id_penulis, $isbn, $penerbit, $tahun_terbit, $jumlah, $lokasi);
            $stmt->execute();
            header('Location: buku.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $id > 0 ? 'Edit Buku' : 'Tambah Buku'; ?> | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="top-links">
            <a href="buku.php">&larr; Kembali ke Daftar Buku</a>
        </div>
        <form method="POST" action="">
            <h1><?php echo $id > 0 ? 'Edit Buku' : 'Tambah Buku'; ?></h1>
            <input type="hidden" name="id_buku" value="<?php echo $id > 0 ? $id : ''; ?>">

            <label for="judul">Judul</label>
            <input type="text" id="judul" name="judul" value="<?php echo htmlspecialchars($book['judul']); ?>" required>

            <label for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <?php foreach ($kategori as $row): ?>
                    <option value="<?php echo $row['id_kategori']; ?>" <?php echo $book['id_kategori'] == $row['id_kategori'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($row['nama_kategori']); ?></option>
                <?php endforeach; ?>
            </select>

            <label for="id_penulis">Penulis</label>
            <select id="id_penulis" name="id_penulis">
                <option value="0">-- Pilih Penulis --</option>
                <?php foreach ($penulis as $row): ?>
                    <option value="<?php echo $row['id_penulis']; ?>" <?php echo $book['id_penulis'] == $row['id_penulis'] ? 'selected' : ''; ?>><?php echo htmlspecialchars($row['nama_penulis']); ?></option>
                <?php endforeach; ?>
            </select>

            <label for="isbn">ISBN</label>
            <input type="text" id="isbn" name="isbn" value="<?php echo htmlspecialchars($book['isbn']); ?>">

            <label for="penerbit">Penerbit</label>
            <input type="text" id="penerbit" name="penerbit" value="<?php echo htmlspecialchars($book['penerbit']); ?>">

            <label for="tahun_terbit">Tahun Terbit</label>
            <input type="number" id="tahun_terbit" name="tahun_terbit" value="<?php echo htmlspecialchars($book['tahun_terbit']); ?>">

            <label for="jumlah">Jumlah</label>
            <input type="number" id="jumlah" name="jumlah" value="<?php echo htmlspecialchars($book['jumlah']); ?>" min="0">

            <label for="lokasi">Lokasi</label>
            <input type="text" id="lokasi" name="lokasi" value="<?php echo htmlspecialchars($book['lokasi']); ?>">

            <button type="submit"><?php echo $id > 0 ? 'Simpan Perubahan' : 'Tambah Buku'; ?></button>
            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
