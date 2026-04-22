<?php
session_start();
require_once 'koneksi.php';

// Login sebagai user demo
$stmt = $koneksi->prepare('SELECT * FROM anggota WHERE email = ? OR telepon = ? LIMIT 1');
$stmt->bind_param('ss', $email, $telepon);
$email = 'user@demo.com';
$telepon = '081234567890';
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $data = $result->fetch_assoc();
    $_SESSION['anggota'] = [
        'id_anggota' => $data['id_anggota'],
        'username' => $data['username'],
        'nama' => $data['nama'],
        'email' => $data['email'],
        'telepon' => $data['telepon'],
        'status' => $data['status']
    ];
    echo "Login berhasil! Redirecting...";
    header('Location: user_profile.php');
    exit;
} else {
    echo "User tidak ditemukan.";
}

mysqli_close($koneksi);
?>