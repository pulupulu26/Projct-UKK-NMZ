<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['user']) || $_SESSION['user']['level'] !== 'admin') {
    header('Location: login.php');
    exit;
}
