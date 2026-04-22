<?php
include 'koneksi.php';

$query = "SELECT id_anggota, username, password, nama FROM anggota WHERE username = 'user'";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    echo "ID: " . $row['id_anggota'] . "<br>";
    echo "Username: " . $row['username'] . "<br>";
    echo "Password (stored): " . $row['password'] . "<br>";
    echo "Password (input): user123<br>";
    echo "Match: " . ($row['password'] == 'user123' ? 'YES' : 'NO') . "<br>";
    echo "Nama: " . $row['nama'] . "<br>";
} else {
    echo "User tidak ditemukan!";
}

mysqli_close($koneksi);
?>