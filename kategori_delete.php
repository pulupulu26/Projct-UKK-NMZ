<?php
require_once 'admin_auth.php';
require_once 'koneksi.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id > 0) {
    $stmt = $koneksi->prepare('DELETE FROM kategori WHERE id_kategori = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
}

header('Location: kategori.php');
exit;
