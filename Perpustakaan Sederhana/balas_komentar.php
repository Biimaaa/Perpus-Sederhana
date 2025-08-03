<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$id_admin = $_SESSION['user']['id'];
$id_komentar = (int)$_POST['id_komentar'];
$id_buku = (int)$_POST['id_buku'];
$isi = $conn->real_escape_string($_POST['isi']);

if ($id_komentar > 0 && $isi !== '') {
    $conn->query("INSERT INTO balasan_komentar (id_komentar, id_admin, isi, waktu) VALUES ($id_komentar, $id_admin, '$isi', NOW())");
}

header("Location: laporan_feedback.php?id=$id_buku");
exit;
