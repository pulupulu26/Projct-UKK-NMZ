<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$user = ['username' => '', 'email' => '', 'nama_lengkap' => '', 'level' => 'petugas'];

if ($id > 0) {
    $stmt = $koneksi->prepare('SELECT * FROM users WHERE id_user = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $koneksi->real_escape_string(trim($_POST['username']));
    $email = $koneksi->real_escape_string(trim($_POST['email']));
    $nama_lengkap = $koneksi->real_escape_string(trim($_POST['nama_lengkap']));
    $level = in_array($_POST['level'], ['admin', 'petugas']) ? $_POST['level'] : 'petugas';
    $password = trim($_POST['password']);

    if ($username === '' || $email === '') {
        $error = 'Username dan email harus diisi.';
    } else {
        // Cek unik username dan email
        $check_query = 'SELECT id_user FROM users WHERE (username = ? OR email = ?) AND id_user != ? LIMIT 1';
        $stmt = $koneksi->prepare($check_query);
        $stmt->bind_param('ssi', $username, $email, $id);
        $stmt->execute();
        $check_result = $stmt->get_result();

        if ($check_result && $check_result->num_rows > 0) {
            $error = 'Username atau email sudah digunakan.';
        } else {
            if (!empty($_POST['id_user'])) {
                $id_user = intval($_POST['id_user']);
                if ($password !== '') {
                    $stmt = $koneksi->prepare('UPDATE users SET username = ?, email = ?, nama_lengkap = ?, level = ?, password = ? WHERE id_user = ?');
                    $stmt->bind_param('sssssi', $username, $email, $nama_lengkap, $level, $password, $id_user);
                } else {
                    $stmt = $koneksi->prepare('UPDATE users SET username = ?, email = ?, nama_lengkap = ?, level = ? WHERE id_user = ?');
                    $stmt->bind_param('ssssi', $username, $email, $nama_lengkap, $level, $id_user);
                }
                $stmt->execute();
            } else {
                if ($password === '') {
                    $error = 'Password harus diisi untuk user baru.';
                } else {
                    $stmt = $koneksi->prepare('INSERT INTO users (username, email, password, nama_lengkap, level) VALUES (?, ?, ?, ?, ?)');
                    $stmt->bind_param('sssss', $username, $email, $password, $nama_lengkap, $level);
                    $stmt->execute();
                }
            }
            if (!isset($error)) {
                header('Location: users.php');
                exit;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $id > 0 ? 'Edit User' : 'Tambah User'; ?> | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container">
        <div class="top-links">
            <a href="users.php">&larr; Kembali ke Daftar Users</a>
        </div>
        <div class="form-card">
            <h1><?php echo $id > 0 ? 'Edit User' : 'Tambah User'; ?></h1>
            <form method="POST" action="">
                <input type="hidden" name="id_user" value="<?php echo $id > 0 ? $id : ''; ?>">

                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>

                <div class="field">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>">
                </div>

                <div class="field">
                    <label for="level">Level</label>
                    <select id="level" name="level">
                        <option value="petugas" <?php echo $user['level'] === 'petugas' ? 'selected' : ''; ?>>Petugas</option>
                        <option value="admin" <?php echo $user['level'] === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>

                <div class="field">
                    <label for="password"><?php echo $id > 0 ? 'Password Baru (kosongkan jika tidak diubah)' : 'Password'; ?></label>
                    <input type="password" id="password" name="password" <?php echo $id === 0 ? 'required' : ''; ?>>
                </div>

                <div class="form-actions">
                    <button type="submit" class="button button-primary"><?php echo $id > 0 ? 'Simpan Perubahan' : 'Tambah User'; ?></button>
                </div>
            </form>
            <?php if (!empty($error)): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>