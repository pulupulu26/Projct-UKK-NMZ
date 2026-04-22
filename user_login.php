<?php
session_start();
if (isset($_SESSION['anggota'])) {
    header('Location: user_dashboard.php');
    exit;
}
require_once 'koneksi.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $koneksi->real_escape_string(trim($_POST['username']));
    $password = trim($_POST['password']);

    if ($username === '' || $password === '') {
        $error = 'Username dan password harus diisi.';
    } else {
        $stmt = $koneksi->prepare('SELECT * FROM anggota WHERE username = ? LIMIT 1');
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows === 1) {
            $anggota = $result->fetch_assoc();
            if ($password == $anggota['password']) {
                $_SESSION['anggota'] = [
                    'id_anggota' => $anggota['id_anggota'],
                    'username' => $anggota['username'],
                    'nama' => $anggota['nama'],
                    'email' => $anggota['email'],
                    'telepon' => $anggota['telepon'],
                    'status' => $anggota['status']
                ];
                header('Location: user_dashboard.php');
                exit;
            }
        }
        $error = 'Login gagal. Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Anggota | Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-box">
        <div style="text-align: center; margin-bottom: 30px;">
            <h1 style="margin: 0 0 8px; font-size: 24px; color: #0066cc;">👤 Login Anggota</h1>
            <p style="color: #6b7280; margin: 0;">Masuk ke akun perpustakaan Anda</p>
        </div>
        
        <?php if ($error): ?>
            <div class="error" style="margin-bottom: 20px;">
                ⚠️ <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">👤 Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">🔒 Password</label>
                <input type="password" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <button type="submit" style="width: 100%; padding: 14px; margin-top: 20px; font-size: 16px;">
                ✨ Masuk Sekarang
            </button>
        </form>

        <div style="text-align: center; margin-top: 24px; padding-top: 20px; border-top: 1px solid #e5e7eb;">
            <p style="margin: 0; color: #6b7280; font-size: 14px;">
                Belum punya akun? 
                <a href="user_register.php" style="color: #0066cc; font-weight: 600;">Daftar sebagai anggota baru</a>
            </p>
        </div>

        <div style="text-align: center; margin-top: 16px;">
            <a href="index.php" style="color: #6b7280; font-size: 13px; text-decoration: none;">← Kembali ke Beranda</a>
        </div>

        <div style="text-align: center; margin-top: 16px; font-size: 12px; color: #9ca3af;">
            <p style="margin: 0;">Demo: username: <strong>user</strong> | password: <strong>user123</strong></p>
        </div>
    </div>
</body>
</html>
