<?php
include 'koneksi.php';

$query = "SELECT username, nama FROM anggota LIMIT 5";
$result = mysqli_query($koneksi, $query);

if ($result && mysqli_num_rows($result) > 0) {
    echo "<h2>User Demo:</h2>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "Username: " . $row['username'] . " - Nama: " . $row['nama'] . "<br>";
    }
} else {
    echo "Tidak ada user demo. Membuat user demo...<br>";
    
    // Insert demo user
    $password = 'user123'; // Plain text password
    $stmt = $koneksi->prepare("INSERT INTO anggota (username, password, nama, email, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $password, $nama, $email, $status);
    
    $username = 'user';
    $nama = 'User Demo';
    $email = 'user@demo.com';
    $status = 'aktif';
    
    if ($stmt->execute()) {
        echo "User demo berhasil dibuat: username=user, password=user123";
    } else {
        echo "Gagal membuat user demo: " . $stmt->error;
    }
}

mysqli_close($koneksi);
?>