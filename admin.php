<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin | Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div>
            <h1 style="font-size: 28px; margin: 0 0 6px;">🏛️ Dashboard Admin</h1>
            <p style="margin: 0; color: #6b7280;">Selamat datang, <strong><?php echo htmlspecialchars($user['nama'] ?: $user['username']); ?></strong></p>
        </div>
        <div style="display: flex; gap: 12px; align-items: center;">
            <a href="admin_profile.php" class="button button-secondary" style="width: auto;">👤 Profil</a>
            <a href="logout.php" class="button button-danger" style="width: auto;">🚪 Keluar</a>
        </div>
    </div>

    <div class="container">
        <!-- Main Menu Cards -->
        <div style="margin-bottom: 40px;">
            <h2 style="margin-bottom: 24px; color: #1a2332;">📊 Menu Utama</h2>
            <div class="card-list">
                <a class="card" href="transaksi.php" style="cursor: pointer; text-decoration: none;">
                    <div style="font-size: 40px; margin-bottom: 12px;">🧾</div>
                    <h3>Kelola Transaksi</h3>
                    <p>Kelola peminjaman, pengembalian, status, dan denda anggota.</p>
                    <div style="margin-top: 12px; color: #0066cc; font-weight: 600;">Kelola Transaksi →</div>
                </a>
                <a class="card" href="buku.php" style="cursor: pointer; text-decoration: none;">
                    <div style="font-size: 40px; margin-bottom: 12px;">📖</div>
                    <h3>Kelola Buku</h3>
                    <p>Tambah, edit, hapus, dan kelola seluruh koleksi buku perpustakaan.</p>
                    <div style="margin-top: 12px; color: #0066cc; font-weight: 600;">Kelola Buku →</div>
                </a>
                <a class="card" href="kategori.php" style="cursor: pointer; text-decoration: none;">
                    <div style="font-size: 40px; margin-bottom: 12px;">🏷️</div>
                    <h3>Kelola Kategori</h3>
                    <p>Atur kategori buku untuk organisasi koleksi yang lebih baik.</p>
                    <div style="margin-top: 12px; color: #0066cc; font-weight: 600;">Kelola Kategori →</div>
                </a>
                <a class="card" href="penulis.php" style="cursor: pointer; text-decoration: none;">
                    <div style="font-size: 40px; margin-bottom: 12px;">✍️</div>
                    <h3>Kelola Penulis</h3>
                    <p>Kelola data penulis dan informasi kontak mereka.</p>
                    <div style="margin-top: 12px; color: #0066cc; font-weight: 600;">Kelola Penulis →</div>
                </a>
                <a class="card" href="anggota.php" style="cursor: pointer; text-decoration: none;">
                    <div style="font-size: 40px; margin-bottom: 12px;">👥</div>
                    <h3>Kelola Anggota</h3>
                    <p>Kelola data anggota perpustakaan dan status mereka.</p>
                    <div style="margin-top: 12px; color: #0066cc; font-weight: 600;">Kelola Anggota →</div>
                </a>
                <a class="card" href="users.php" style="cursor: pointer; text-decoration: none;">
                    <div style="font-size: 40px; margin-bottom: 12px;">👨‍💼</div>
                    <h3>Kelola Users</h3>
                    <p>Kelola akun admin dan petugas perpustakaan.</p>
                    <div style="margin-top: 12px; color: #0066cc; font-weight: 600;">Kelola Users →</div>
                </a>
            </div>
        </div>

        <!-- Quick Info -->
        <div class="surface-card" style="margin-bottom: 30px;">
            <h2 style="margin-bottom: 20px; color: #1a2332;">ℹ️ Informasi Cepat</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                <div style="padding: 16px; background: #e6f2ff; border-radius: 12px; border-left: 4px solid #0066cc;">
                    <div style="font-size: 28px; margin-bottom: 8px;">📚</div>
                    <p style="margin: 0; color: #6b7280; font-size: 13px;">Total Buku</p>
                    <h3 style="margin: 6px 0 0; color: #0066cc;">Kelola Buku</h3>
                </div>
                <div style="padding: 16px; background: #f0e6ff; border-radius: 12px; border-left: 4px solid #7c3aed;">
                    <div style="font-size: 28px; margin-bottom: 8px;">👤</div>
                    <p style="margin: 0; color: #6b7280; font-size: 13px;">Total Anggota</p>
                    <h3 style="margin: 6px 0 0; color: #7c3aed;">Kelola Anggota</h3>
                </div>
                <div style="padding: 16px; background: #e6ffe6; border-radius: 12px; border-left: 4px solid #28a745;">
                    <div style="font-size: 28px; margin-bottom: 8px;">📅</div>
                    <p style="margin: 0; color: #6b7280; font-size: 13px;">Peminjaman Aktif</p>
                    <h3 style="margin: 6px 0 0; color: #28a745;">Lihat Detail</h3>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div style="text-align: center; padding-top: 20px; border-top: 1px solid #e5e7eb; color: #9ca3af; font-size: 13px;">
            <p style="margin: 0;">Sistem Perpustakaan Digital v1.0 | © 2026</p>
            <p style="margin: 6px 0 0;">Login sebagai: <strong><?php echo htmlspecialchars($user['username']); ?></strong></p>
        </div>
    </div>
</body>
</html>
