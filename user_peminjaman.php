<?php
session_start();
if (!isset($_SESSION['anggota'])) {
    header('Location: user_login.php');
    exit;
}
require_once 'koneksi.php';

$anggota_id = $_SESSION['anggota']['id_anggota'];
$search = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');

$sql = "SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.tanggal_pengembalian, p.status, p.denda,
                 b.judul, b.isbn
          FROM peminjaman p
          LEFT JOIN buku b ON p.id_buku = b.id_buku
          WHERE p.id_anggota = ?";

$conditions = [];
$params = [$anggota_id];
$types = 'i';

if ($search !== '') {
    $conditions[] = '(b.judul LIKE ? OR b.isbn LIKE ?)';
    $params[] = "%{$search}%";
    $params[] = "%{$search}%";
    $types .= 'ss';
}

if ($status !== '') {
    $conditions[] = 'p.status = ?';
    $params[] = $status;
    $types .= 's';
}

if (count($conditions) > 0) {
    $sql .= ' AND ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY p.tanggal_pinjam DESC';

if ($stmt = $koneksi->prepare($sql)) {
    $stmt->bind_param($types, ...$params);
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
    <title>Peminjaman Saya | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Peminjaman Saya</h1>
        <div class="toolbar">
            <a href="user_dashboard.php">Dashboard</a>
            <a href="user_books.php" class="button button-secondary">Daftar Buku</a>
        </div>
        <form class="search-form" method="get" action="user_peminjaman.php">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari judul buku atau ISBN...">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="dipinjam"<?php echo $status === 'dipinjam' ? ' selected' : ''; ?>>Dipinjam</option>
                <option value="kembali"<?php echo $status === 'kembali' ? ' selected' : ''; ?>>Kembali</option>
                <option value="terlambat"<?php echo $status === 'terlambat' ? ' selected' : ''; ?>>Terlambat</option>
            </select>
            <button type="submit" class="button">Filter</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul Buku</th>
                    <th>ISBN</th>
                    <th>Pinjam</th>
                    <th>Kembali</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $no = 1; ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal_pinjam'])); ?></td>
                            <td><?php echo date('d-m-Y', strtotime($row['tanggal_kembali'])); ?></td>
                            <td>
                                <?php if ($row['status'] === 'dipinjam'): ?>
                                    <span class="status-dipinjam">Dipinjam</span>
                                <?php elseif ($row['status'] === 'kembali'): ?>
                                    <span class="status-kembali">Kembali</span>
                                <?php else: ?>
                                    <span class="status-terlambat">Terlambat</span>
                                <?php endif; ?>
                            </td>
                            <td>Rp <?php echo number_format($row['denda'], 0, ',', '.'); ?></td>
                            <td>
                                <?php if ($row['status'] === 'dipinjam' || $row['status'] === 'terlambat'): ?>
                                    <a class="action" href="user_kembalikan.php?id=<?php echo $row['id_peminjaman']; ?>" onclick="return confirm('Konfirmasi pengembalian buku?');">Kembalikan</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="8" style="text-align:center;">Belum ada riwayat peminjaman.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>


