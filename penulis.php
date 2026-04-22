<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$result = $koneksi->query('SELECT * FROM penulis ORDER BY id_penulis DESC');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Penulis | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Kelola Penulis</h1>
        <div class="top-actions">
            <a href="penulis_form.php">Tambah Penulis</a>
            <a href="admin.php" class="button button-secondary">Kembali</a>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penulis</th>
                    <th>Kontak</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $no = 1; ?><?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama_penulis']); ?></td>
                            <td><?php echo htmlspecialchars($row['kontak']); ?></td>
                            <td>
                                <a class="small-link" href="penulis_form.php?id=<?php echo $row['id_penulis']; ?>">Edit</a>
                                <a class="small-link delete" href="penulis_delete.php?id=<?php echo $row['id_penulis']; ?>" onclick="return confirm('Hapus penulis ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center;">Belum ada data penulis.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

