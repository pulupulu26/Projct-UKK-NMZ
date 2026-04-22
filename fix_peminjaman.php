<?php
require_once 'koneksi.php';

echo "Updating peminjaman table to make id_user nullable...\n";

// Alter table to make id_user nullable
$alter_query = "ALTER TABLE peminjaman MODIFY COLUMN id_user INT UNSIGNED NULL";
if ($koneksi->query($alter_query)) {
    echo "id_user column updated to nullable successfully!\n";
} else {
    echo "Error updating id_user: " . $koneksi->error . "\n";
}

// Update existing records with id_user = 0 to NULL
$update_query = "UPDATE peminjaman SET id_user = NULL WHERE id_user = 0";
if ($koneksi->query($update_query)) {
    echo "Existing records with id_user=0 updated to NULL.\n";
} else {
    echo "Error updating records: " . $koneksi->error . "\n";
}

echo "Update completed.\n";
?>