<?php
session_start();
if (!isset($_SESSION['anggota'])) {
    header('Location: user_login.php');
    exit;
}
require_once 'koneksi.php';

$id_buku = isset($_GET['id']) ? intval($_GET['id']) : 0;
$anggota_id = $_SESSION['anggota']['id_anggota'];

if ($id_buku <= 0) {
    header('Location: user_books.php');
    exit;
}

$stmt = $koneksi->prepare('SELECT id_buku, judul, jumlah FROM buku WHERE id_buku = ? LIMIT 1');
$stmt->bind_param('i', $id_buku);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows !== 1) {
    header('Location: user_books.php');
    exit;
}
$buku = $result->fetch_assoc();

if ($buku['jumlah'] <= 0) {
    header('Location: user_books.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tanggal_pinjam = date('Y-m-d');
    $tanggal_kembali = date('Y-m-d', strtotime('+7 days'));

    $stmt = $koneksi->prepare('INSERT INTO peminjaman (id_anggota, id_buku, id_user, tanggal_pinjam, tanggal_kembali, status, denda) VALUES (?, ?, NULL, ?, ?, ?, 0)');
    $status = 'dipinjam';
    $stmt->bind_param('iisss', $anggota_id, $id_buku, $tanggal_pinjam, $tanggal_kembali, $status);
    $stmt->execute();

    $stmt = $koneksi->prepare('UPDATE buku SET jumlah = jumlah - 1 WHERE id_buku = ?');
    $stmt->bind_param('i', $id_buku);
    $stmt->execute();

    header('Location: user_peminjaman.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pinjam Buku | Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f7fb; margin: 0; }
        .container { max-width: 620px; margin: 40px auto; padding: 0 16px; }
        .card { background: #fff; border: 1px solid #dfe3ea; border-radius: 8px; padding: 24px; }
        .card h1 { margin-top: 0; }
        .card p { margin: 12px 0; }
        button { margin-top: 18px; padding: 12px 18px; border: none; border-radius: 4px; background: #198754; color: #fff; font-weight: bold; cursor: pointer; }
        .link { display: inline-block; margin-top: 12px; text-decoration: none; color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h1>Pinjam Buku</h1>
            <p>Judul: <?php echo htmlspecialchars($buku['judul']); ?></p>
            <p>Stok tersedia: <?php echo $buku['jumlah']; ?></p>
            <p>Tanggal pinjam: <?php echo date('d-m-Y'); ?></p>
            <p>Jatuh tempo: <?php echo date('d-m-Y', strtotime('+7 days')); ?></p>
            <form method="POST" action="">
                <button type="submit">Konfirmasi Pinjam</button>
            </form>
            <a class="link" href="user_books.php">Batal dan kembali ke daftar buku</a>
        </div>
    </div>
</body>
</html>
