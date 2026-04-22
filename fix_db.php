<?php
require_once 'koneksi.php';

echo "Checking users table structure...\n";

// Cek apakah kolom email sudah ada
$result = $koneksi->query("SHOW COLUMNS FROM users LIKE 'email'");
if ($result->num_rows == 0) {
    echo "Kolom email tidak ada, menambahkan...\n";

    // Tambah kolom email
    $alter_query = "ALTER TABLE users ADD COLUMN email VARCHAR(150) UNIQUE AFTER username";
    if ($koneksi->query($alter_query)) {
        echo "Kolom email berhasil ditambahkan!\n";
    } else {
        echo "Error menambah kolom email: " . $koneksi->error . "\n";
    }
} else {
    echo "Kolom email sudah ada.\n";
}

// Update data admin
echo "Updating admin data...\n";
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

echo "Testing login...\n";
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