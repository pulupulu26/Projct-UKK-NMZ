<?php
require_once 'koneksi.php';
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $koneksi->real_escape_string(trim($_POST['nama']));
    $alamat = $koneksi->real_escape_string(trim($_POST['alamat']));
    $telepon = $koneksi->real_escape_string(trim($_POST['telepon']));
    $email = $koneksi->real_escape_string(trim($_POST['email']));

    if ($nama === '' || $email === '' || $telepon === '') {
        $error = 'Nama, email, dan telepon harus diisi.';
    } else {
        // Cek apakah email sudah ada
        $stmt = $koneksi->prepare('SELECT id_anggota FROM anggota WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $error = 'Email sudah terdaftar. Gunakan email lain.';
        } else {
            $stmt = $koneksi->prepare('INSERT INTO anggota (nama, alamat, telepon, email) VALUES (?, ?, ?, ?)');
            $stmt->bind_param('ssss', $nama, $alamat, $telepon, $email);
            if ($stmt->execute()) {
                $success = 'Pendaftaran berhasil! Silakan login dengan email dan telepon Anda.';
            } else {
                $error = 'Terjadi kesalahan saat mendaftar. Coba lagi.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota | Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="page-container">
        <div class="form-card" style="max-width: 500px; margin: 40px auto;">
            <div style="text-align: center; margin-bottom: 30px;">
                <h1 style="margin: 0 0 8px; font-size: 24px; color: #0066cc;">✨ Daftar Anggota</h1>
                <p style="color: #6b7280; margin: 0;">Bergabunglah dengan perpustakaan kami</p>
            </div>

            <?php if ($error): ?>
                <div class="error" style="margin-bottom: 20px;">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success" style="margin-bottom: 20px;">
                    ✅ <?php echo htmlspecialchars($success); ?>
                    <br><br>
                    <a href="user_login.php" class="button button-primary" style="width: 100%; justify-content: center;">Masuk Sekarang</a>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="nama">👤 Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap" required autofocus>
                    </div>

                    <div class="form-group">
                        <label for="alamat">🏠 Alamat (Opsional)</label>
                        <textarea id="alamat" name="alamat" placeholder="Masukkan alamat Anda" style="min-height: 80px;"></textarea>
                    </div>

                    <div class="form-group">
                        <label for="telepon">📱 Nomor Telepon</label>
                        <input type="tel" id="telepon" name="telepon" placeholder="Contoh: 081234567890" required>
                    </div>

                    <div class="form-group">
                        <label for="email">📧 Email</label>
                        <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
                    </div>

                    <button type="submit" style="width: 100%; padding: 14px; margin-top: 20px; font-size: 16px;">
                        🚀 Daftar Sekarang
                    </button>
                </form>

                <div style="text-align: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
                    <p style="margin: 0; color: #6b7280; font-size: 14px;">
                        Sudah punya akun? 
                        <a href="user_login.php" style="color: #0066cc; font-weight: 600;">Login di sini</a>
                    </p>
                </div>

                <div style="text-align: center; margin-top: 16px;">
                    <a href="index.php" style="color: #6b7280; font-size: 13px; text-decoration: none;">← Kembali ke Beranda</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
