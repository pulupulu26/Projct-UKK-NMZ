<?php
include 'koneksi.php';

// Add missing columns to users table
$queries = [
    "ALTER TABLE users ADD COLUMN telepon VARCHAR(50) DEFAULT NULL AFTER email",
    "ALTER TABLE users ADD COLUMN foto_profil VARCHAR(255) DEFAULT NULL AFTER telepon",
    "ALTER TABLE users ADD COLUMN status ENUM('aktif','nonaktif') DEFAULT 'aktif' AFTER foto_profil"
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