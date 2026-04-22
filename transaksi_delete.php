<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$id = intval($_GET['id'] ?? 0);
if ($id > 0) {
    $stmt = $koneksi->prepare('DELETE FROM peminjaman WHERE id_peminjaman = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}
header('Location: transaksi.php');
exit;
