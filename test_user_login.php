<?php
session_start();
require_once 'koneksi.php';

// Simulasi login sebagai user
$username = 'user';
$password = 'user123';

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
        echo "Login berhasil! Redirecting...";
        header('Location: user_dashboard.php');
        exit;
    } else {
        echo "Password salah!";
    }
} else {
    echo "User tidak ditemukan!";
}

mysqli_close($koneksi);
?>