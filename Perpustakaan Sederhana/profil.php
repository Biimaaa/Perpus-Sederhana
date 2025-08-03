<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}
$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Profil</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Profil Pengguna</h1>
    <a href="<?= $user['username'] == 'admin' ? 'admin_dashboard.php' : 'index.php' ?>" class="logout-link">⬅ Kembali</a>
</header>

<div class="container">
    <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
    <p><strong>Status:</strong> <?= $user['username'] == 'admin' ? 'Admin' : 'User' ?></p>
    <a href="logout.php" class="btn">Logout</a>
</div>
</body>
</html>
