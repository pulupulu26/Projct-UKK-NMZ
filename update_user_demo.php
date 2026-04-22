<?php
include 'koneksi.php';

// Update user demo dengan telepon
$stmt = $koneksi->prepare("UPDATE anggota SET telepon = ? WHERE email = ?");
$stmt->bind_param("ss", $telepon, $email);

$telepon = '081234567890';
$email = 'user@demo.com';

if ($stmt->execute()) {
    echo "User demo berhasil diupdate dengan nomor telepon: 081234567890";
} else {
    echo "Gagal update: " . $stmt->error;
}

mysqli_close($koneksi);
?>