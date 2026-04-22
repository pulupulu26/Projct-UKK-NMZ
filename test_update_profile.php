<?php
session_start();
require_once 'koneksi.php';

// Simulasi session user
$_SESSION['anggota'] = [
    'id_anggota' => 1, // Asumsi ID user demo adalah 1
    'username' => 'user',
    'nama' => 'User Demo',
    'email' => 'user@demo.com',
    'telepon' => '081234567890'
];

// Update profil dengan data lengkap
$nama = 'User Demo Updated';
$username = 'user';
$email = 'user@demo.com';
$telepon = '081234567890';
$tanggal_lahir = '1990-01-01';
$jenis_kelamin = 'L';

$stmt = $koneksi->prepare('UPDATE anggota SET nama=?, username=?, email=?, telepon=?, tanggal_lahir=?, jenis_kelamin=? WHERE id_anggota=?');
$stmt->bind_param('ssssssi', $nama, $username, $email, $telepon, $tanggal_lahir, $jenis_kelamin, $id_anggota);
$id_anggota = 1;

if ($stmt->execute()) {
    echo "Profil berhasil diupdate!<br>";
    echo "Nama: $nama<br>";
    echo "Username: $username<br>";
    echo "Email: $email<br>";
    echo "Telepon: $telepon<br>";
    echo "Tanggal Lahir: $tanggal_lahir<br>";
    echo "Jenis Kelamin: $jenis_kelamin<br>";
} else {
    echo "Gagal update: " . $stmt->error;
}

mysqli_close($koneksi);
?>