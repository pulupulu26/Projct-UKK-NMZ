<?php
include 'koneksi.php';

// Add missing columns to anggota table
$queries = [
    "ALTER TABLE anggota ADD COLUMN tanggal_lahir DATE DEFAULT NULL AFTER email",
    "ALTER TABLE anggota ADD COLUMN jenis_kelamin ENUM('L','P') DEFAULT NULL AFTER tanggal_lahir"
];

foreach ($queries as $query) {
    if (mysqli_query($koneksi, $query)) {
        echo "Query executed successfully: " . $query . "<br>";
    } else {
        echo "Error executing query: " . $query . " - " . mysqli_error($koneksi) . "<br>";
    }
}

echo "<br>Database update completed.";

mysqli_close($koneksi);
?>