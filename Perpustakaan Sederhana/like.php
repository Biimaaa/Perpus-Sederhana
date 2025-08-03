<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$id_buku = (int)$_POST['id_buku'];
$id_user = $_SESSION['user']['id'];

$cek = $conn->query("SELECT * FROM like_buku WHERE id_buku = $id_buku AND id_user = $id_user");

if ($cek->num_rows > 0) {
    // Sudah like → unlike
    $conn->query("DELETE FROM like_buku WHERE id_buku = $id_buku AND id_user = $id_user");
    $conn->query("UPDATE buku SET likes = likes - 1 WHERE id = $id_buku");
} else {
    // Belum like → like
    $conn->query("INSERT INTO like_buku (id_buku, id_user) VALUES ($id_buku, $id_user)");
    $conn->query("UPDATE buku SET likes = likes + 1 WHERE id = $id_buku");
}

header("Location: detail_buku.php?id=$id_buku");
