<?php
require_once 'koneksi.php';

echo "Testing database connection...\n";

if ($koneksi->connect_error) {
    die('Connection failed: ' . $koneksi->connect_error);
}

echo "Connected successfully!\n";

$query = $koneksi->query('SELECT * FROM users');
if ($query) {
    echo "Tabel users ditemukan. Data:\n";
    while ($row = $query->fetch_assoc()) {
        echo 'ID: ' . $row['id_user'] . ', Username: ' . $row['username'] . ', Email: ' . $row['email'] . ', Password: ' . $row['password'] . "\n";
    }
} else {
    echo 'Error: ' . $koneksi->error . "\n";
}

$query2 = $koneksi->query('SELECT COUNT(*) as total FROM users');
if ($query2) {
    $row = $query2->fetch_assoc();
    echo "Total users: " . $row['total'] . "\n";
}

echo "Testing login query...\n";
$username = 'admin';
$password = 'admin123';
$stmt = $koneksi->prepare('SELECT id_user, username, nama_lengkap, level FROM users WHERE username = ? AND password = ? LIMIT 1');
$stmt->bind_param('ss', $username, $password);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows === 1) {
    $user = $result->fetch_assoc();
    echo "Login berhasil! User: " . $user['username'] . "\n";
} else {
    echo "Login gagal!\n";
}
?>