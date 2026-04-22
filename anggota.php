<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$search = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');

$conditions = [];
$params = [];
$types = '';

if ($search !== '') {
    $conditions[] = '(nama LIKE ? OR email LIKE ? OR telepon LIKE ?)';
    for ($i = 0; $i < 3; $i++) {
        $params[] = "%{$search}%";
    }
    $types .= 'sss';
}

if ($status !== '') {
    $conditions[] = 'status = ?';
    $params[] = $status;
    $types .= 's';
}

$sql = 'SELECT * FROM anggota';
if (count($conditions) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY id_anggota DESC';

if ($stmt = $koneksi->prepare($sql)) {
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $koneksi->query($sql);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Anggota | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Kelola Anggota</h1>
        <div class="top-actions">
            <a href="anggota_form.php">Tambah Anggota</a>
            <a href="admin.php" class="button button-secondary">Kembali</a>
        </div>
        <form class="search-form" method="get" action="anggota.php">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari nama, email, telepon...">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="aktif"<?php echo $status === 'aktif' ? ' selected' : ''; ?>>Aktif</option>
                <option value="nonaktif"<?php echo $status === 'nonaktif' ? ' selected' : ''; ?>>Nonaktif</option>
            </select>
            <button type="submit" class="button">Cari</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $no = 1; ?><?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                            <td><?php echo htmlspecialchars($row['telepon']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td>
                                <a class="small-link" href="anggota_form.php?id=<?php echo $row['id_anggota']; ?>">Edit</a>
                                <a class="small-link delete" href="anggota_delete.php?id=<?php echo $row['id_anggota']; ?>" onclick="return confirm('Hapus anggota ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="7" style="text-align:center;">Belum ada anggota.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

