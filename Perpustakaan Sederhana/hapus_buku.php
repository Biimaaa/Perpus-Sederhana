<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Hapus dari database
    $conn->query("DELETE FROM buku WHERE id = $id");
}

header("Location: admin_dashboard.php");
exit;
