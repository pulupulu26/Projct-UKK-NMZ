<?php
session_start();
if (!isset($_SESSION['anggota'])) {
    header('Location: user_login.php');
    exit;
}
require_once 'koneksi.php';

$search = trim($_GET['q'] ?? '');
$category = intval($_GET['category'] ?? 0);
$author = intval($_GET['author'] ?? 0);

$kategoriList = [];
$penulisList = [];
$kategoriResult = $koneksi->query('SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori');
$penulisResult = $koneksi->query('SELECT id_penulis, nama_penulis FROM penulis ORDER BY nama_penulis');
if ($kategoriResult) {
    while ($row = $kategoriResult->fetch_assoc()) {
        $kategoriList[] = $row;
    }
}
if ($penulisResult) {
    while ($row = $penulisResult->fetch_assoc()) {
        $penulisList[] = $row;
    }
}

$sql = "SELECT b.id_buku, b.judul, b.isbn, b.penerbit, b.tahun_terbit, b.jumlah, b.lokasi, k.nama_kategori, p.nama_penulis
          FROM buku b
          LEFT JOIN kategori k ON b.id_kategori = k.id_kategori
          LEFT JOIN penulis p ON b.id_penulis = p.id_penulis";
$conditions = [];
$params = [];
$types = '';

if ($search !== '') {
    $conditions[] = '(b.judul LIKE ? OR b.isbn LIKE ? OR b.penerbit LIKE ? OR k.nama_kategori LIKE ? OR p.nama_penulis LIKE ?)';
    for ($i = 0; $i < 5; $i++) {
        $params[] = "%{$search}%";
    }
    $types .= 'sssss';
}

if ($category > 0) {
    $conditions[] = 'b.id_kategori = ?';
    $params[] = $category;
    $types .= 'i';
}

if ($author > 0) {
    $conditions[] = 'b.id_penulis = ?';
    $params[] = $author;
    $types .= 'i';
}

if (count($conditions) > 0) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}
$sql .= ' ORDER BY b.judul ASC';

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
    <title>Daftar Buku | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Daftar Buku</h1>
        <div class="toolbar">
            <a href="user_dashboard.php">Kembali ke Dashboard</a>
            <a href="user_peminjaman.php" class="button button-secondary">Peminjaman Saya</a>
        </div>
        <form class="search-form" method="get" action="user_books.php">
            <input type="text" name="q" value="<?php echo htmlspecialchars($search); ?>" placeholder="Cari judul, ISBN, penerbit, kategori, penulis...">
            <select name="category">
                <option value="0">Semua Kategori</option>
                <?php foreach ($kategoriList as $kategori): ?>
                    <option value="<?php echo $kategori['id_kategori']; ?>"<?php echo $kategori['id_kategori'] === $category ? ' selected' : ''; ?>><?php echo htmlspecialchars($kategori['nama_kategori']); ?></option>
                <?php endforeach; ?>
            </select>
            <select name="author">
                <option value="0">Semua Penulis</option>
                <?php foreach ($penulisList as $penulis): ?>
                    <option value="<?php echo $penulis['id_penulis']; ?>"<?php echo $penulis['id_penulis'] === $author ? ' selected' : ''; ?>><?php echo htmlspecialchars($penulis['nama_penulis']); ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="button">Cari</button>
        </form>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>ISBN</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Jumlah</th>
                    <th>Lokasi</th>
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
                            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                            <td><?php echo htmlspecialchars($row['nama_penulis']); ?></td>
                            <td><?php echo htmlspecialchars($row['isbn']); ?></td>
                            <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                            <td><?php echo htmlspecialchars($row['tahun_terbit']); ?></td>
                            <td><?php echo $row['jumlah']; ?></td>
                            <td><?php echo htmlspecialchars($row['lokasi']); ?></td>
                            <td>
                                <?php if ($row['jumlah'] > 0): ?>
                                    <a class="action" href="user_pinjam.php?id=<?php echo $row['id_buku']; ?>">Pinjam</a>
                                <?php else: ?>
                                    <span class="status-empty">Habis</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="10" style="text-align:center;">Belum ada buku dalam katalog.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
