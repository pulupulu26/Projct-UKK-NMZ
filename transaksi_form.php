<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$id = intval($_GET['id'] ?? 0);
$anggotaList = [];
$bukuList = [];
$petugasList = [];

$anggotaResult = $koneksi->query('SELECT id_anggota, nama FROM anggota ORDER BY nama');
$bukuResult = $koneksi->query('SELECT id_buku, judul FROM buku ORDER BY judul');
$petugasResult = $koneksi->query('SELECT id_user, username FROM users ORDER BY username');

while ($row = $anggotaResult->fetch_assoc()) {
    $anggotaList[] = $row;
}
while ($row = $bukuResult->fetch_assoc()) {
    $bukuList[] = $row;
}
while ($row = $petugasResult->fetch_assoc()) {
    $petugasList[] = $row;
}

$transaction = [
    'id_anggota' => '',
    'id_buku' => '',
    'id_user' => '',
    'tanggal_pinjam' => date('Y-m-d'),
    'tanggal_kembali' => date('Y-m-d', strtotime('+7 days')),
    'tanggal_pengembalian' => '',
    'status' => 'dipinjam',
    'denda' => '0.00',
];

if ($id > 0) {
    $stmt = $koneksi->prepare('SELECT * FROM peminjaman WHERE id_peminjaman = ? LIMIT 1');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $transaction = $result->fetch_assoc() ?: $transaction;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id'] ?? 0);
    $transaction['id_anggota'] = intval($_POST['id_anggota'] ?? 0);
    $transaction['id_buku'] = intval($_POST['id_buku'] ?? 0);
    $transaction['id_user'] = intval($_POST['id_user'] ?? 0);
    $transaction['tanggal_pinjam'] = $_POST['tanggal_pinjam'] ?? '';
    $transaction['tanggal_kembali'] = $_POST['tanggal_kembali'] ?? '';
    $transaction['tanggal_pengembalian'] = $_POST['tanggal_pengembalian'] ?? null;
    $transaction['status'] = $_POST['status'] ?? 'dipinjam';
    $transaction['denda'] = number_format((float)($_POST['denda'] ?? 0), 2, '.', '');

    if ($transaction['id_anggota'] > 0 && $transaction['id_buku'] > 0 && $transaction['id_user'] > 0 && $transaction['tanggal_pinjam'] && $transaction['tanggal_kembali']) {
        if ($id > 0) {
            $stmt = $koneksi->prepare('UPDATE peminjaman SET id_anggota = ?, id_buku = ?, id_user = ?, tanggal_pinjam = ?, tanggal_kembali = ?, tanggal_pengembalian = ?, status = ?, denda = ? WHERE id_peminjaman = ?');
            $stmt->bind_param('iiissssdi', $transaction['id_anggota'], $transaction['id_buku'], $transaction['id_user'], $transaction['tanggal_pinjam'], $transaction['tanggal_kembali'], $transaction['tanggal_pengembalian'], $transaction['status'], $transaction['denda'], $id);
        } else {
            $stmt = $koneksi->prepare('INSERT INTO peminjaman (id_anggota, id_buku, id_user, tanggal_pinjam, tanggal_kembali, tanggal_pengembalian, status, denda) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->bind_param('iiissssd', $transaction['id_anggota'], $transaction['id_buku'], $transaction['id_user'], $transaction['tanggal_pinjam'], $transaction['tanggal_kembali'], $transaction['tanggal_pengembalian'], $transaction['status'], $transaction['denda']);
        }
        $stmt->execute();
        header('Location: transaksi.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?php echo $id > 0 ? 'Edit' : 'Tambah'; ?> Transaksi | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1><?php echo $id > 0 ? 'Edit' : 'Tambah'; ?> Transaksi Peminjaman</h1>
        <div class="toolbar">
            <a href="transaksi.php" class="button button-secondary">Kembali ke Daftar</a>
        </div>
        <form method="post" class="form-card">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <label>Anggota</label>
            <select name="id_anggota" required>
                <option value="">Pilih Anggota</option>
                <?php foreach ($anggotaList as $anggota): ?>
                    <option value="<?php echo $anggota['id_anggota']; ?>"<?php echo $transaction['id_anggota'] == $anggota['id_anggota'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($anggota['nama']); ?></option>
                <?php endforeach; ?>
            </select>
            <label>Buku</label>
            <select name="id_buku" required>
                <option value="">Pilih Buku</option>
                <?php foreach ($bukuList as $buku): ?>
                    <option value="<?php echo $buku['id_buku']; ?>"<?php echo $transaction['id_buku'] == $buku['id_buku'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($buku['judul']); ?></option>
                <?php endforeach; ?>
            </select>
            <label>Petugas</label>
            <select name="id_user" required>
                <option value="">Pilih Petugas</option>
                <?php foreach ($petugasList as $petugas): ?>
                    <option value="<?php echo $petugas['id_user']; ?>"<?php echo $transaction['id_user'] == $petugas['id_user'] ? ' selected' : ''; ?>><?php echo htmlspecialchars($petugas['username']); ?></option>
                <?php endforeach; ?>
            </select>
            <label>Tanggal Pinjam</label>
            <input type="date" name="tanggal_pinjam" value="<?php echo htmlspecialchars($transaction['tanggal_pinjam']); ?>" required>
            <label>Tanggal Kembali</label>
            <input type="date" name="tanggal_kembali" value="<?php echo htmlspecialchars($transaction['tanggal_kembali']); ?>" required>
            <label>Tanggal Pengembalian</label>
            <input type="date" name="tanggal_pengembalian" value="<?php echo htmlspecialchars($transaction['tanggal_pengembalian']); ?>">
            <label>Status</label>
            <select name="status" required>
                <option value="dipinjam"<?php echo $transaction['status'] === 'dipinjam' ? ' selected' : ''; ?>>Dipinjam</option>
                <option value="kembali"<?php echo $transaction['status'] === 'kembali' ? ' selected' : ''; ?>>Kembali</option>
                <option value="terlambat"<?php echo $transaction['status'] === 'terlambat' ? ' selected' : ''; ?>>Terlambat</option>
            </select>
            <label>Denda</label>
            <input type="number" step="0.01" name="denda" value="<?php echo htmlspecialchars($transaction['denda']); ?>" min="0">
            <button type="submit" class="button">Simpan</button>
        </form>
    </div>
</body>
</html>
