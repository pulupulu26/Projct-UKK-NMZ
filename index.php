<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Perpustakaan | Beranda</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container">
        <!-- Hero Section -->
        <div class="hero-card">
            <h1 class="page-title">📚 Sistem Perpustakaan Digital</h1>
            <p class="page-intro" style="font-size: 16px; line-height: 1.8;">
                Selamat datang di platform manajemen perpustakaan modern kami. 
                Kelola koleksi buku, anggota, dan peminjaman dengan mudah dan efisien.
                <br><br>
                <strong>Untuk Admin:</strong> Login dengan username dan password. 
                <strong>Untuk Anggota:</strong> Daftar dan login dengan email untuk meminjam buku.
            </p>
        </div>

        <!-- Main Actions -->
        <div class="card-list">
            <a class="card" href="login.php" style="cursor: pointer; text-decoration: none;">
                <div style="font-size: 36px; margin-bottom: 12px;">👨‍💼</div>
                <h3>Login Admin</h3>
                <p>Akses dashboard admin untuk mengelola sistem perpustakaan, termasuk manajemen buku, kategori, dan anggota.</p>
                <div style="margin-top: 16px;">
                    <span style="display: inline-block; background: #e6f2ff; color: #0066cc; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;">Masuk →</span>
                </div>
            </a>

            <a class="card" href="user_login.php" style="cursor: pointer; text-decoration: none;">
                <div style="font-size: 36px; margin-bottom: 12px;">👤</div>
                <h3>Login Anggota</h3>
                <p>Login sebagai anggota terdaftar untuk melihat koleksi buku, meminjam, dan mengembalikan buku.</p>
                <div style="margin-top: 16px;">
                    <span style="display: inline-block; background: #e6f2ff; color: #0066cc; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;">Masuk →</span>
                </div>
            </a>

            <a class="card" href="user_register.php" style="cursor: pointer; text-decoration: none;">
                <div style="font-size: 36px; margin-bottom: 12px;">✨</div>
                <h3>Daftar Anggota Baru</h3>
                <p>Belum punya akun? Daftar sekarang sebagai anggota perpustakaan untuk mendapatkan akses penuh.</p>
                <div style="margin-top: 16px;">
                    <span style="display: inline-block; background: #e6ffe6; color: #28a745; padding: 6px 12px; border-radius: 20px; font-size: 13px; font-weight: 600;">Daftar →</span>
                </div>
            </a>
        </div>

        <!-- Features -->
        <div class="surface-card" style="margin-top: 40px;">
            <h2 style="text-align: center; margin-bottom: 30px; color: #0066cc;">✨ Fitur Unggulan</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
                <div style="padding: 16px; background: #f5f8fb; border-radius: 12px; border-left: 4px solid #0066cc;">
                    <div style="font-size: 24px; margin-bottom: 8px;">📖</div>
                    <h4 style="margin: 0 0 8px; color: #1a2332;">Manajemen Buku</h4>
                    <p style="margin: 0; color: #6b7280; font-size: 14px;">Tambah, edit, dan kelola koleksi buku dengan informasi lengkap.</p>
                </div>
                <div style="padding: 16px; background: #f5f8fb; border-radius: 12px; border-left: 4px solid #0066cc;">
                    <div style="font-size: 24px; margin-bottom: 8px;">🏷️</div>
                    <h4 style="margin: 0 0 8px; color: #1a2332;">Kategori & Penulis</h4>
                    <p style="margin: 0; color: #6b7280; font-size: 14px;">Organisir buku berdasarkan kategori dan informasi penulis.</p>
                </div>
                <div style="padding: 16px; background: #f5f8fb; border-radius: 12px; border-left: 4px solid #0066cc;">
                    <div style="font-size: 24px; margin-bottom: 8px;">👥</div>
                    <h4 style="margin: 0 0 8px; color: #1a2332;">Manajemen Anggota</h4>
                    <p style="margin: 0; color: #6b7280; font-size: 14px;">Kelola data anggota dan status keanggotaan mereka.</p>
                </div>
                <div style="padding: 16px; background: #f5f8fb; border-radius: 12px; border-left: 4px solid #0066cc;">
                    <div style="font-size: 24px; margin-bottom: 8px;">📅</div>
                    <h4 style="margin: 0 0 8px; color: #1a2332;">Peminjaman Buku</h4>
                    <p style="margin: 0; color: #6b7280; font-size: 14px;">Catat peminjaman dan pengembalian dengan otomatis.</p>
                </div>
                <div style="padding: 16px; background: #f5f8fb; border-radius: 12px; border-left: 4px solid #0066cc;">
                    <div style="font-size: 24px; margin-bottom: 8px;">🔐</div>
                    <h4 style="margin: 0 0 8px; color: #1a2332;">Keamanan Data</h4>
                    <p style="margin: 0; color: #6b7280; font-size: 14px;">Sistem login aman dengan enkripsi password.</p>
                </div>
                <div style="padding: 16px; background: #f5f8fb; border-radius: 12px; border-left: 4px solid #0066cc;">
                    <div style="font-size: 24px; margin-bottom: 8px;">📊</div>
                    <h4 style="margin: 0 0 8px; color: #1a2332;">Laporan Real-time</h4>
                    <p style="margin: 0; color: #6b7280; font-size: 14px;">Dashboard dengan informasi terkini tentang buku dan peminjaman.</p>
                </div>
            </div>
        </div>

        <!-- Footer Info -->
        <div style="text-align: center; margin-top: 40px; padding-top: 30px; border-top: 1px solid #e5e7eb;">
            <p style="color: #6b7280; margin: 0; font-size: 14px;">
                <strong>💡 Demo Account:</strong> Username: <code style="background: #f5f8fb; padding: 2px 6px; border-radius: 4px;">admin</code> | Password: <code style="background: #f5f8fb; padding: 2px 6px; border-radius: 4px;">admin123</code>
            </p>
            <p style="color: #9ca3af; margin: 8px 0 0; font-size: 13px;">
                Sistem Perpustakaan Digital © 2026 | Dibangun dengan PHP, MySQL, dan HTML5 CSS3
            </p>
        </div>
    </div>
</body>
</html>