<?php
// koneksi.php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'perpus';

$koneksi = new mysqli($host, $user, $password, $database);

if ($koneksi->connect_error) {
    die('Koneksi gagal: ' . $koneksi->connect_error);
}

$koneksi->set_charset('utf8mb4');

// contoh penggunaan:
// $query = $koneksi->query("SELECT * FROM buku");
// while ($row = $query->fetch_assoc()) {
//     var_dump($row);
// }
?>
