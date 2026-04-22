<?php
include 'koneksi.php';

// Update password untuk user demo
$username = 'user';
$password = 'user123';

$stmt = $koneksi->prepare("UPDATE anggota SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $password, $username);

if ($stmt->execute()) {
    echo "Password berhasil diupdate untuk user: $username<br>";
    echo "Password baru: $password";
} else {
    echo "Gagal update password: " . $stmt->error;
}

mysqli_close($koneksi);
?>