<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_buku = (int)$_POST['id_buku'];
$id_user = $_SESSION['user']['id'];
$nilai = (int)$_POST['nilai'];

// Cek apakah user sudah rating
$cek = $conn->query("SELECT * FROM rating WHERE id_buku = $id_buku AND id_user = $id_user");

if ($cek->num_rows == 0 && $nilai >= 1 && $nilai <= 5) {
    $conn->query("INSERT INTO rating (id_buku, id_user, nilai) VALUES ($id_buku, $id_user, $nilai)");
}

header("Location: detail_buku.php?id=$id_buku");
