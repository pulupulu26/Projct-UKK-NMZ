<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$result = $koneksi->query('SELECT * FROM kategori ORDER BY id_kategori DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Kategori | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Kelola Kategori</h1>
        <div class="top-actions">
            <a href="kategori_form.php">Tambah Kategori</a>
            <a href="admin.php" class="button button-secondary">Kembali</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $no = 1; ?><?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                            <td><?php echo htmlspecialchars($row['deskripsi']); ?></td>
                            <td>
                                <a class="small-link" href="kategori_form.php?id=<?php echo $row['id_kategori']; ?>">Edit</a>
                                <a class="small-link delete" href="kategori_delete.php?id=<?php echo $row['id_kategori']; ?>" onclick="return confirm('Hapus kategori ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;">Belum ada kategori.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

