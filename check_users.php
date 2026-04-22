<?php
require_once 'koneksi.php';
$q = $koneksi->query('SELECT username,password FROM users');
if ($q) {
    while ($r = $q->fetch_assoc()) {
        echo $r['username'] . ':' . $r['password'] . PHP_EOL;
    }
} else {
    echo 'ERROR: ' . $koneksi->error . PHP_EOL;
}
?>