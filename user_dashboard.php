<?php
session_start();
if (!isset($_SESSION['anggota'])) {
    header('Location: user_login.php');
    exit;
}
$anggota = $_SESSION['anggota'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard User | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="header">
        <div>
            <h1 style="font-size: 28px; margin: 0 0 6px;">📚 Selamat Datang Di Perpustakaan Digital</h1>
            <p style="margin: 0; color: #6b7280;">Halo, <strong><?php echo htmlspecialchars($anggota['nama']); ?></strong> - Silakan pilih layanan peminjaman buku</p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="user_profile.php" class="button button-secondary" style="width: auto;">👤 Profil</a>
            <a href="logout.php" class="button button-danger" style="width: auto;">🚪 Keluar</a>
        </div>
    </div>
    <div class="container">
        <div class="card-list">
            <a class="card" href="user_books.php">
                <h3>Daftar Buku</h3>
                <p>Lihat semua buku yang tersedia untuk dipinjam.</p>
            </a>
            <a class="card" href="user_peminjaman.php">
                <h3>Peminjaman Saya</h3>
                <p>Lihat status pinjaman dan lakukan pengembalian.</p>
            </a>
        </div>
    </div>
</body>
</html>
