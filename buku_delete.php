<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    // First, delete related peminjaman records
    $stmt_peminjaman = $koneksi->prepare('DELETE FROM peminjaman WHERE id_buku = ?');
    $stmt_peminjaman->bind_param('i', $id);
    $stmt_peminjaman->execute();
    $stmt_peminjaman->close();

    // Then, delete the book
    $stmt = $koneksi->prepare('DELETE FROM buku WHERE id_buku = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
}

header('Location: buku.php');
exit;
