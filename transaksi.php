<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$search = trim($_GET['q'] ?? '');
$status = trim($_GET['status'] ?? '');
$anggotaId = intval($_GET['anggota'] ?? 0);
$bukuId = intval($_GET['buku'] ?? 0);
$petugasId = intval($_GET['petugas'] ?? 0);

$anggotaList = [];
$bukuList = [];
$petugasList = [];

$anggotaResult = $koneksi->query('SELECT id_anggota, nama FROM anggota ORDER BY nama');
$bukuResult = $koneksi->query('SELECT id_buku, judul FROM buku ORDER BY judul');
$petugasResult = $koneksi->query('SELECT id_user, username FROM users ORDER BY username');

if ($anggotaResult) {
    while ($row = $anggotaResult->fetch_assoc()) {
        $anggotaList[] = $row;
    }
}
if ($bukuResult) {
    while ($row = $bukuResult->fetch_assoc()) {
        $bukuList[] = $row;
    }
}
if ($petugasResult) {
    while ($row = $petugasResult->fetch_assoc()) {
        $petugasList[] = $row;
    }
}

$sql = "SELECT p.id_peminjaman, p.tanggal_pinjam, p.tanggal_kembali, p.tanggal_pengembalian, p.status, p.denda,
               a.nama AS anggota_nama, b.judul AS buku_judul, u.username AS petugas_username
          FROM peminjaman p
          JOIN anggota a ON p.id_anggota = a.id_anggota
          JOIN buku b ON p.id_buku = b.id_buku
          JOIN users u ON p.id_user = u.id_user";

$conditions = [];
$params = [];
$types = '';

if ($search !== '') {
    $conditions[] = '(a.nama LIKE ? OR b.judul LIKE ? OR u.username LIKE ?)';
    for ($i = 0; $i < 3; $i++) {
        $params[] = "%{$search}%";
    }
    $types .= 'sss';
}

if ($status !== '') {
    $conditions[] = 'p.status = ?';
    $params[] = $status;
    $types .= 's';
}

if ($anggotaId > 0) {
    $conditions[] = 'p.id_anggota = ?';
    $params[] = $anggotaId;
    $types .= 'i';
}

if ($bukuId > 0) {
    $conditions[] = 'p.id_buku = ?';
    $params[] = $bukuId;
    $types .= 'i';
}

if ($petugasId > 0) {
    $conditions[] = 'p.id_user = ?';
    $params[] = $petugasId;
    $types .= 'i';
}

if (count($conditions) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' ORDER BY p.id_peminjaman DESC';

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
    <title>CRUD Transaksi | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Kelola Transaksi Peminjaman</h1>
        <div class="toolbar">
            <a href="transaksi_form.php">Tambah Transaksi</a>
            <button onclick="window.print()" class="button button-secondary">Print</button>
            <a href="admin.php" class="button button-secondary">Kembali ke Dashboard</a>
        </div>
        <form class="search-form" method="get" action="transaksi.php">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari anggota, buku, petugas...">
            <select name="status">
                <option value="">Semua Status</option>
                <option value="dipinjam"<?php echo $status === 'dipinjam' ? ' selected' : ''; ?>>Dipinjam</option>
                <option value="kembali"<?php echo $status === 'kembali' ? ' selected' : ''; ?>>Kembali</option>
                <option value="terlambat"<?php echo $status === 'terlambat' ? ' selected' : ''; ?>>Terlambat</option>
            </select>
            <select name="anggota">
                <option value="0">Semua Anggota</option>
                <?php foreach ($anggotaList as $anggota): ?>
                    <option value="<?php echo $anggota['id_anggota']; ?>"<?php echo $anggota['id_anggota'] === $anggotaId ? ' selected' : ''; ?>><?php echo htmlspecialchars($anggota['nama']); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="buku">
                <option value="0">Semua Buku</option>
                <?php foreach ($bukuList as $buku): ?>
                    <option value="<?php echo $buku['id_buku']; ?>"<?php echo $buku['id_buku'] === $bukuId ? ' selected' : ''; ?>><?php echo htmlspecialchars($buku['judul']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button">Cari</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Anggota</th>
                    <th>Buku</th>
                    <th>Petugas</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Tgl Pengembalian</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result && $result->num_rows > 0): ?>
                    <?php $no = 1; ?><?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['anggota_nama']); ?></td>
                            <td><?php echo htmlspecialchars($row['buku_judul']); ?></td>
                            <td><?php echo htmlspecialchars($row['petugas_username']); ?></td>
                            <td><?php echo htmlspecialchars($row['tanggal_pinjam']); ?></td>
                            <td><?php echo htmlspecialchars($row['tanggal_kembali']); ?></td>
                            <td><?php echo htmlspecialchars($row['tanggal_pengembalian']); ?></td>
                            <td><?php echo htmlspecialchars($row['status']); ?></td>
                            <td><?php echo number_format($row['denda'], 2, ',', '.'); ?></td>
                            <td>
                                <a class="action" href="transaksi_form.php?id=<?php echo $row['id_peminjaman']; ?>">Edit</a>
                                <a class="action delete" href="transaksi_delete.php?id=<?php echo $row['id_peminjaman']; ?>" onclick="return confirm('Hapus transaksi ini?');">Hapus</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="10" style="text-align:center;">Belum ada transaksi.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>

