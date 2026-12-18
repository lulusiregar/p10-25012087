<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['id_login'], $_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
