<?php
session_start();
if (!isset($_SESSION['anggota'])) {
    header('Location: user_login.php');
    exit;
}
require_once 'koneksi.php';

$id_peminjaman = isset($_GET['id']) ? intval($_GET['id']) : 0;
$anggota_id = $_SESSION['anggota']['id_anggota'];

if ($id_peminjaman <= 0) {
    header('Location: user_peminjaman.php');
    exit;
}

$stmt = $koneksi->prepare('SELECT id_peminjaman, id_buku, tanggal_kembali, status FROM peminjaman WHERE id_peminjaman = ? AND id_anggota = ? LIMIT 1');
$stmt->bind_param('ii', $id_peminjaman, $anggota_id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows !== 1) {
    header('Location: user_peminjaman.php');
    exit;
}
$peminjaman = $result->fetch_assoc();

if ($peminjaman['status'] === 'kembali') {
    header('Location: user_peminjaman.php');
    exit;
}

$tanggal_pengembalian = date('Y-m-d');
$status_baru = 'kembali';
$denda = 0;

if (strtotime($tanggal_pengembalian) > strtotime($peminjaman['tanggal_kembali'])) {
    $diff = strtotime($tanggal_pengembalian) - strtotime($peminjaman['tanggal_kembali']);
    $lama_terlambat = ceil($diff / 86400);
    $denda = $lama_terlambat * 5000;
    $status_baru = 'terlambat';
}

$stmt = $koneksi->prepare('UPDATE peminjaman SET tanggal_pengembalian = ?, status = ?, denda = ? WHERE id_peminjaman = ?');
$stmt->bind_param('ssii', $tanggal_pengembalian, $status_baru, $denda, $id_peminjaman);
$stmt->execute();

$stmt = $koneksi->prepare('UPDATE buku SET jumlah = jumlah + 1 WHERE id_buku = ?');
$stmt->bind_param('i', $peminjaman['id_buku']);
$stmt->execute();

header('Location: user_peminjaman.php');
exit;
