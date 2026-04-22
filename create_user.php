<?php
include 'koneksi.php';

// Check if user already exists
$stmt = $koneksi->prepare("SELECT id_anggota FROM anggota WHERE username = ?");
$stmt->bind_param("s", $username);
$username = 'user';
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "User 'user' sudah ada. Mengupdate password...<br>";
    $stmt = $koneksi->prepare("UPDATE anggota SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $password, $username);
    $password = 'user123';
    if ($stmt->execute()) {
        echo "✅ Password berhasil diupdate!<br>";
    } else {
        echo "❌ Gagal update password: " . $stmt->error . "<br>";
    }
} else {
    echo "User 'user' tidak ada. Membuat user baru...<br>";
    $stmt = $koneksi->prepare("INSERT INTO anggota (username, password, nama, email, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $password, $nama, $email, $status);
    
    $username = 'user';
    $password = 'user123';
    $nama = 'User Demo';
    $email = 'user@demo.com';
    $status = 'aktif';
    
    if ($stmt->execute()) {
        echo "✅ User berhasil dibuat!<br>";
    } else {
        echo "❌ Gagal membuat user: " . $stmt->error . "<br>";
    }
}

// Display user info
$stmt = $koneksi->prepare("SELECT id_anggota, username, password, nama, email, status FROM anggota WHERE username = ?");
$stmt->bind_param("s", $username);
$username = 'user';
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<br><h3>Data User:</h3>";
    echo "ID: " . $row['id_anggota'] . "<br>";
    echo "Username: " . $row['username'] . "<br>";
    echo "Password: " . $row['password'] . "<br>";
    echo "Nama: " . $row['nama'] . "<br>";
    echo "Email: " . $row['email'] . "<br>";
    echo "Status: " . $row['status'] . "<br>";
}

mysqli_close($koneksi);
?>