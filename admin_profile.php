<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$user_id = $_SESSION['user']['id'];
$user = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $koneksi->real_escape_string(trim($_POST['username']));
    $email = $koneksi->real_escape_string(trim($_POST['email']));
    $nama_lengkap = $koneksi->real_escape_string(trim($_POST['nama_lengkap']));
    $level = in_array($_POST['level'], ['admin', 'petugas']) ? $_POST['level'] : 'petugas';
    $telepon = $koneksi->real_escape_string(trim($_POST['telepon']));
    $status = in_array($_POST['status'], ['aktif', 'nonaktif']) ? $_POST['status'] : 'aktif';
    $password = trim($_POST['password']);
    $foto_profil = '';

    // Handle file upload
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/profil/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $file_name = uniqid() . '_' . basename($_FILES['foto_profil']['name']);
        $target_file = $upload_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if image file is a actual image or fake image
        $check = getimagesize($_FILES['foto_profil']['tmp_name']);
        if ($check !== false) {
            // Check file size (max 5MB)
            if ($_FILES['foto_profil']['size'] <= 5000000) {
                // Allow certain file formats
                if (in_array($imageFileType, ['jpg', 'png', 'jpeg', 'gif'])) {
                    if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $target_file)) {
                        $foto_profil = $target_file;
                    } else {
                        $error = 'Gagal mengupload foto profil.';
                    }
                } else {
                    $error = 'Format file tidak didukung. Gunakan JPG, JPEG, PNG, atau GIF.';
                }
            } else {
                $error = 'Ukuran file terlalu besar. Maksimal 5MB.';
            }
        } else {
            $error = 'File bukan gambar yang valid.';
        }
    }

    if ($username === '' || $email === '') {
        $error = 'Username dan email harus diisi.';
    } else {
        // Check unique username and email
        $check_query = 'SELECT id_user FROM users WHERE (username = ? OR email = ?) AND id_user != ? LIMIT 1';
        $stmt = $koneksi->prepare($check_query);
        $stmt->bind_param('ssi', $username, $email, $user_id);
        $stmt->execute();
        $check_result = $stmt->get_result();

        if ($check_result && $check_result->num_rows > 0) {
            $error = 'Username atau email sudah digunakan.';
        } else {
            $update_fields = ['username = ?', 'email = ?', 'nama_lengkap = ?', 'level = ?', 'telepon = ?', 'status = ?'];
            $params = [$username, $email, $nama_lengkap, $level, $telepon, $status];
            $types = 'ssssss';

            if ($password !== '') {
                $update_fields[] = 'password = ?';
                $params[] = $password;
                $types .= 's';
            }

            if ($foto_profil !== '') {
                $update_fields[] = 'foto_profil = ?';
                $params[] = $foto_profil;
                $types .= 's';
            }

            $params[] = $user_id;
            $types .= 'i';

            $sql = 'UPDATE users SET ' . implode(', ', $update_fields) . ' WHERE id_user = ?';
            $stmt = $koneksi->prepare($sql);
            $stmt->bind_param($types, ...$params);

            if ($stmt->execute()) {
                // Update session
                $_SESSION['user']['username'] = $username;
                $_SESSION['user']['nama'] = $nama_lengkap;
                $_SESSION['user']['level'] = $level;
                $success = 'Profil berhasil diperbarui.';
            } else {
                $error = 'Gagal memperbarui profil: ' . $stmt->error;
            }
        }
    }
}

// Get current user data
$stmt = $koneksi->prepare('SELECT * FROM users WHERE id_user = ? LIMIT 1');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Admin | Perpustakaan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Profil Admin</h1>
        <div class="toolbar">
            <a href="admin.php" class="button button-secondary">Kembali ke Dashboard</a>
        </div>

        <?php if (!empty($error)): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="form-card">
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="profile-photo-section">
                    <div class="current-photo">
                        <?php if (!empty($user['foto_profil']) && file_exists($user['foto_profil'])): ?>
                            <img src="<?php echo htmlspecialchars($user['foto_profil']); ?>" alt="Foto Profil" class="profile-img">
                        <?php else: ?>
                            <div class="profile-placeholder">👤</div>
                        <?php endif; ?>
                    </div>
                    <div class="photo-upload">
                        <label for="foto_profil">Foto Profil (JPG, PNG, GIF - Max 5MB)</label>
                        <input type="file" id="foto_profil" name="foto_profil" accept="image/*">
                    </div>
                </div>

                <div class="field">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" required>
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                </div>

                <div class="field">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap'] ?? ''); ?>">
                </div>

                <div class="field">
                    <label for="telepon">Nomor Telepon</label>
                    <input type="tel" id="telepon" name="telepon" value="<?php echo htmlspecialchars($user['telepon'] ?? ''); ?>">
                </div>

                <div class="field">
                    <label for="level">Level/Role</label>
                    <select id="level" name="level">
                        <option value="petugas" <?php echo ($user['level'] ?? '') === 'petugas' ? 'selected' : ''; ?>>Petugas</option>
                        <option value="admin" <?php echo ($user['level'] ?? '') === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>

                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="aktif" <?php echo ($user['status'] ?? '') === 'aktif' ? 'selected' : ''; ?>>Aktif</option>
                        <option value="nonaktif" <?php echo ($user['status'] ?? '') === 'nonaktif' ? 'selected' : ''; ?>>Nonaktif</option>
                    </select>
                </div>

                <div class="field">
                    <label for="password">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" id="password" name="password">
                </div>

                <div class="form-actions">
                    <button type="submit" class="button button-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
