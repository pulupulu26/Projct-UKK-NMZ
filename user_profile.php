<?php
session_start();
if (!isset($_SESSION['anggota'])) {
    header('Location: user_login.php');
    exit;
}

require_once 'koneksi.php';
$anggota = $_SESSION['anggota'];
$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = mysqli_real_escape_string($koneksi, trim($_POST['nama']));
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $email = mysqli_real_escape_string($koneksi, trim($_POST['email']));
    $telepon = mysqli_real_escape_string($koneksi, trim($_POST['telepon']));
    $tanggal_lahir = trim($_POST['tanggal_lahir']);
    $jenis_kelamin = trim($_POST['jenis_kelamin']);
    $password_baru = trim($_POST['password_baru']);

    // Validasi input
    if (empty($nama) || empty($username) || empty($email)) {
        $error = 'Nama, username, dan email harus diisi.';
    } else {
        // Cek apakah username sudah digunakan user lain
        $stmt = $koneksi->prepare('SELECT id_anggota FROM anggota WHERE username = ? AND id_anggota != ?');
        $stmt->bind_param('si', $username, $anggota['id_anggota']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $error = 'Username sudah digunakan.';
        } else {
            // Cek apakah email sudah digunakan user lain
            $stmt = $koneksi->prepare('SELECT id_anggota FROM anggota WHERE email = ? AND id_anggota != ?');
            $stmt->bind_param('si', $email, $anggota['id_anggota']);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $error = 'Email sudah digunakan.';
            } else {
                // Update data anggota
                if (!empty($password_baru)) {
                    $stmt = $koneksi->prepare('UPDATE anggota SET nama=?, username=?, email=?, telepon=?, tanggal_lahir=?, jenis_kelamin=?, password=? WHERE id_anggota=?');
                    $stmt->bind_param('sssssssi', $nama, $username, $email, $telepon, $tanggal_lahir, $jenis_kelamin, $password_baru, $anggota['id_anggota']);
                } else {
                    $stmt = $koneksi->prepare('UPDATE anggota SET nama=?, username=?, email=?, telepon=?, tanggal_lahir=?, jenis_kelamin=? WHERE id_anggota=?');
                    $stmt->bind_param('ssssssi', $nama, $username, $email, $telepon, $tanggal_lahir, $jenis_kelamin, $anggota['id_anggota']);
                }

                if ($stmt->execute()) {
                    $message = 'Profil berhasil diperbarui.';
                    // Update session data
                    $_SESSION['anggota']['nama'] = $nama;
                    $_SESSION['anggota']['username'] = $username;
                    $_SESSION['anggota']['email'] = $email;
                    $_SESSION['anggota']['telepon'] = $telepon;
                    $_SESSION['anggota']['tanggal_lahir'] = $tanggal_lahir;
                    $_SESSION['anggota']['jenis_kelamin'] = $jenis_kelamin;
                } else {
                    $error = 'Gagal memperbarui profil: ' . $stmt->error;
                }
            }
        }
    }
}

// Ambil data terbaru dari database
$stmt = $koneksi->prepare('SELECT * FROM anggota WHERE id_anggota = ?');
$stmt->bind_param('i', $anggota['id_anggota']);
$stmt->execute();
$result = $stmt->get_result();
$current_data = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Perpustakaan Digital</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .profile-form {
            max-width: 600px;
            margin: 0 auto;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #374151;
        }
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #0066cc;
        }
        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #a7f3d0;
        }
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #fecaca;
        }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <h1 style="font-size: 28px; margin: 0 0 6px;">👤 Profil Saya</h1>
            <p style="margin: 0; color: #6b7280;">Kelola informasi profil Anda</p>
        </div>
        <a href="user_dashboard.php" class="button button-secondary" style="width: auto;">← Kembali ke Dashboard</a>
    </div>

    <div class="container">
        <div class="surface-card profile-form">
            <?php if ($message): ?>
                <div class="success">✅ <?php echo htmlspecialchars($message); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error">⚠️ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="nama">Nama Lengkap *</label>
                    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($current_data['nama'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($current_data['username'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email *</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($current_data['email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="telepon">Nomor Telepon</label>
                    <input type="tel" id="telepon" name="telepon" value="<?php echo htmlspecialchars($current_data['telepon'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="<?php echo htmlspecialchars($current_data['tanggal_lahir'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin">
                        <option value="">Pilih Jenis Kelamin</option>
                        <option value="L" <?php echo ($current_data['jenis_kelamin'] ?? '') === 'L' ? 'selected' : ''; ?>>Laki-laki</option>
                        <option value="P" <?php echo ($current_data['jenis_kelamin'] ?? '') === 'P' ? 'selected' : ''; ?>>Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="password_baru">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" id="password_baru" name="password_baru" placeholder="Masukkan password baru">
                </div>

                <button type="submit" class="button button-primary" style="width: 100%; padding: 14px; font-size: 16px; margin-top: 20px;">
                    💾 Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
</body>
</html>