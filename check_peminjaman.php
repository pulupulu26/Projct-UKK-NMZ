<?php
include 'koneksi.php';

$query = "DESCRIBE peminjaman";
$result = mysqli_query($koneksi, $query);

if ($result) {
    echo "<h2>Struktur Tabel Peminjaman:</h2>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "Field: " . $row['Field'] . " - Type: " . $row['Type'] . "<br>";
    }
} else {
    echo "Error: " . mysqli_error($koneksi);
}

mysqli_close($koneksi);
?>