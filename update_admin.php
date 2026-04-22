<?php
require_once 'koneksi.php';

echo "Updating admin data...\n";

// Update admin dengan email dan password
$stmt = $koneksi->prepare("UPDATE users SET email = ?, nama_lengkap = ?, password = ? WHERE username = ?");
$email = 'admin@perpus.com';
$nama = 'Administrator';
$password = 'admin123';
$username = 'admin';

$stmt->bind_param('ssss', $email, $nama, $password, $username);

if ($stmt->execute()) {
    echo "Admin data updated successfully!\n";
} else {
    echo "Error updating admin: " . $stmt->error . "\n";
}

// Verifikasi data
$query = $koneksi->query('SELECT * FROM users');
if ($query) {
    echo "Current admin data:\n";
    while ($row = $query->fetch_assoc()) {
        echo 'ID: ' . $row['id_user'] . ', Username: ' . $row['username'] . ', Email: ' . $row['email'] . ', Nama: ' . $row['nama_lengkap'] . "\n";
    }
}

echo "Testing login again...\n";
$username = 'admin';
$password = 'admin123';
$stmt = $koneksi->prepare('SELECT id_user, username, nama_lengkap, level FROM users WHERE username = ? AND password = ? LIMIT 1');
$stmt->bind_param('ss', $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();
    echo "Login berhasil! User: " . $user['username'] . ", Nama: " . $user['nama_lengkap'] . "\n";
} else {
    echo "Login gagal!\n";
}
?>