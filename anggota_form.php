<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$anggota = ['nama' => '', 'alamat' => '', 'telepon' => '', 'email' => '', 'status' => 'aktif'];

if ($id > 0) {
    $stmt = $koneksi->prepare('SELECT * FROM anggota WHERE id_anggota = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $anggota = $result->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $koneksi->real_escape_string(trim($_POST['nama']));
    $alamat = $koneksi->real_escape_string(trim($_POST['alamat']));
    $telepon = $koneksi->real_escape_string(trim($_POST['telepon']));
    $email = $koneksi->real_escape_string(trim($_POST['email']));
    $status = in_array($_POST['status'], ['aktif', 'nonaktif']) ? $_POST['status'] : 'aktif';

    if ($nama === '') {
        $error = 'Nama anggota harus diisi.';
    } else {
        // Cek unik email
        $check_query = 'SELECT id_anggota FROM anggota WHERE email = ? AND id_anggota != ? LIMIT 1';
        $stmt_check = $koneksi->prepare($check_query);
        $stmt_check->bind_param('si', $email, $id);
        $stmt_check->execute();
        $check_result = $stmt_check->get_result();

        if ($check_result && $check_result->num_rows > 0) {
            $error = 'Email sudah digunakan oleh anggota lain.';
        } else {
            if (!empty($_POST['id_anggota'])) {
                $id_anggota = intval($_POST['id_anggota']);
                $stmt = $koneksi->prepare('UPDATE anggota SET nama = ?, alamat = ?, telepon = ?, email = ?, status = ? WHERE id_anggota = ?');
                $stmt->bind_param('sssssi', $nama, $alamat, $telepon, $email, $status, $id_anggota);
                $stmt->execute();
            } else {
                $stmt = $koneksi->prepare('INSERT INTO anggota (nama, alamat, telepon, email, status) VALUES (?, ?, ?, ?, ?)');
                $stmt->bind_param('sssss', $nama, $alamat, $telepon, $email, $status);
                $stmt->execute();
            }
            header('Location: anggota.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $id > 0 ? 'Edit Anggota' : 'Tambah Anggota'; ?> | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="top-links">
            <a href="anggota.php">&larr; Kembali ke Daftar Anggota</a>
        </div>
        <form method="POST" action="">
            <h1><?php echo $id > 0 ? 'Edit Anggota' : 'Tambah Anggota'; ?></h1>
            <input type="hidden" name="id_anggota" value="<?php echo $id > 0 ? $id : ''; ?>">

            <label for="nama">Nama</label>
            <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($anggota['nama']); ?>" required>

            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat"><?php echo htmlspecialchars($anggota['alamat']); ?></textarea>

            <label for="telepon">Telepon</label>
            <input type="text" id="telepon" name="telepon" value="<?php echo htmlspecialchars($anggota['telepon']); ?>">

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($anggota['email']); ?>">

            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="aktif" <?php echo $anggota['status'] === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                <option value="nonaktif" <?php echo $anggota['status'] === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
            </select>

            <button type="submit"><?php echo $id > 0 ? 'Simpan Perubahan' : 'Tambah Anggota'; ?></button>
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>
