<?php
include 'koneksi.php';

// Insert demo user
$password = 'user123';
$username = 'user';
$nama = 'User Demo';
$email = 'user@demo.com';
$status = 'aktif';

$stmt = $koneksi->prepare("INSERT INTO anggota (username, password, nama, email, status) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $username, $password, $nama, $email, $status);

if ($stmt->execute()) {
    echo "User demo berhasil dibuat!<br>";
    echo "Username: user<br>";
    echo "Password: user123<br>";
    echo "Email: user@demo.com";
} else {
    echo "Gagal membuat user demo: " . $stmt->error;
}

mysqli_close($koneksi);
?>