<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$kategori = ['nama_kategori' => '', 'deskripsi' => ''];

if ($id > 0) {
    $stmt = $koneksi->prepare('SELECT * FROM kategori WHERE id_kategori = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $kategori = $result->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_kategori = $koneksi->real_escape_string(trim($_POST['nama_kategori']));
    $deskripsi = $koneksi->real_escape_string(trim($_POST['deskripsi']));

    if ($nama_kategori === '') {
        $error = 'Nama kategori harus diisi.';
    } else {
        if (!empty($_POST['id_kategori'])) {
            $id_kategori = intval($_POST['id_kategori']);
            $stmt = $koneksi->prepare('UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id_kategori = ?');
            $stmt->bind_param('ssi', $nama_kategori, $deskripsi, $id_kategori);
            $stmt->execute();
        } else {
            $stmt = $koneksi->prepare('INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)');
            $stmt->bind_param('ss', $nama_kategori, $deskripsi);
            $stmt->execute();
        }
        header('Location: kategori.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $id > 0 ? 'Edit Kategori' : 'Tambah Kategori'; ?> | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="top-links">
            <a href="kategori.php">&larr; Kembali ke Daftar Kategori</a>
        </div>
        <form method="POST" action="">
            <h1><?php echo $id > 0 ? 'Edit Kategori' : 'Tambah Kategori'; ?></h1>
            <input type="hidden" name="id_kategori" value="<?php echo $id > 0 ? $id : ''; ?>">

            <label for="nama_kategori">Nama Kategori</label>
            <input type="text" id="nama_kategori" name="nama_kategori" value="<?php echo htmlspecialchars($kategori['nama_kategori']); ?>" required>

            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi"><?php echo htmlspecialchars($kategori['deskripsi']); ?></textarea>

            <button type="submit"><?php echo $id > 0 ? 'Simpan Perubahan' : 'Tambah Kategori'; ?></button>
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
