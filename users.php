<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$result = $koneksi->query('SELECT * FROM users ORDER BY id_user DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Users | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container">
        <h1>Kelola Users</h1>
        <div class="toolbar">
            <a href="user_form.php">Tambah User</a>
            <a href="admin.php" class="button button-secondary">Kembali ke Dashboard</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Nama Lengkap</th>
                        <th>Level</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php $no = 1; ?><?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td><?php echo htmlspecialchars($row['username']); ?></td>
                                <td><?php echo htmlspecialchars($row['email']); ?></td>
                                <td><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td><?php echo htmlspecialchars($row['level']); ?></td>
                                <td>
                                    <a class="action" href="user_form.php?id=<?php echo $row['id_user']; ?>">Edit</a>
                                    <a class="action delete" href="user_delete.php?id=<?php echo $row['id_user']; ?>" onclick="return confirm('Hapus user ini?');">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6" style="text-align:center;">Belum ada user.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
