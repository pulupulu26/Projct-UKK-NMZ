<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$penulis = ['nama_penulis' => '', 'kontak' => ''];

if ($id > 0) {
    $stmt = $koneksi->prepare('SELECT * FROM penulis WHERE id_penulis = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $penulis = $result->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_penulis = $koneksi->real_escape_string(trim($_POST['nama_penulis']));
    $kontak = $koneksi->real_escape_string(trim($_POST['kontak']));

    if ($nama_penulis === '') {
        $error = 'Nama penulis harus diisi.';
    } else {
        if (!empty($_POST['id_penulis'])) {
            $id_penulis = intval($_POST['id_penulis']);
            $stmt = $koneksi->prepare('UPDATE penulis SET nama_penulis = ?, kontak = ? WHERE id_penulis = ?');
            $stmt->bind_param('ssi', $nama_penulis, $kontak, $id_penulis);
            $stmt->execute();
        } else {
            $stmt = $koneksi->prepare('INSERT INTO penulis (nama_penulis, kontak) VALUES (?, ?)');
            $stmt->bind_param('ss', $nama_penulis, $kontak);
            $stmt->execute();
        }
        header('Location: penulis.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $id > 0 ? 'Edit Penulis' : 'Tambah Penulis'; ?> | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="top-links">
            <a href="penulis.php">&larr; Kembali ke Daftar Penulis</a>
        </div>
        <form method="POST" action="">
            <h1><?php echo $id > 0 ? 'Edit Penulis' : 'Tambah Penulis'; ?></h1>
            <input type="hidden" name="id_penulis" value="<?php echo $id > 0 ? $id : ''; ?>">

            <label for="nama_penulis">Nama Penulis</label>
            <input type="text" id="nama_penulis" name="nama_penulis" value="<?php echo htmlspecialchars($penulis['nama_penulis']); ?>" required>

            <label for="kontak">Kontak</label>
            <input type="text" id="kontak" name="kontak" value="<?php echo htmlspecialchars($penulis['kontak']); ?>">

            <button type="submit"><?php echo $id > 0 ? 'Simpan Perubahan' : 'Tambah Penulis'; ?></button>
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
