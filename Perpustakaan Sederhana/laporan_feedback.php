<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['username'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: login.php");
    exit;
}

$id_buku = (int)$_GET['id'];

$buku = $conn->query("SELECT * FROM buku WHERE id = $id_buku")->fetch_assoc();
if (!$buku) {
    echo "Buku tidak ditemukan.";
    exit;
}

// Komentar utama
$komentar = $conn->query("
    SELECT k.id, k.isi, u.username, k.waktu 
    FROM komentar k 
    JOIN user u ON k.id_user = u.id 
    WHERE k.id_buku = $id_buku 
    ORDER BY k.waktu DESC
");

// Balasan komentar
$balasan = [];
$result_balasan = $conn->query("SELECT * FROM balasan_komentar WHERE id_komentar IN (SELECT id FROM komentar WHERE id_buku = $id_buku)");
while ($row = $result_balasan->fetch_assoc()) {
    $balasan[$row['id_komentar']][] = $row;
}

// Statistik like & rating
$total_like = $conn->query("SELECT COUNT(*) as total FROM like_buku WHERE id_buku = $id_buku")->fetch_assoc()['total'];
$rata_rating = $conn->query("SELECT ROUND(AVG(nilai), 1) as rata FROM rating WHERE id_buku = $id_buku")->fetch_assoc()['rata'] ?? '-';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Feedback - <?= htmlspecialchars($buku['judul']) ?></title>
    <style>
        :root {
            --primary: #4361ee;
            --primary-hover: #3a56d4;
            --primary-light: #e6ebff;
            --secondary: #f8f9fa;
            --text: #2b2d42;
            --text-light: #6c757d;
            --border: #e0e0e0;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            --shadow-hover: 0 4px 12px rgba(0, 0, 0, 0.12);
            --radius: 8px;
            --transition: all 0.2s ease;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background-color: #f5f7ff;
            color: var(--text);
            line-height: 1.6;
            padding: 20px;
        }

        .header {
            background-color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: var(--shadow);
            border-radius: var(--radius);
            margin-bottom: 30px;
        }

        .header-title {
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: 600;
        }

        .profile-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-pic {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-weight: 600;
        }

        .username {
            font-weight: 500;
        }

        .logout-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: var(--radius);
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: var(--transition);
        }

        .logout-btn:hover {
            background-color: var(--primary-hover);
            box-shadow: var(--shadow-hover);
        }

        .container {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
        }

        h2 {
            color: var(--primary);
            margin-bottom: 20px;
        }

        .info-box {
            background-color: var(--primary-light);
            padding: 15px;
            border-radius: var(--radius);
            display: flex;
            justify-content: space-between;
            margin-bottom: 25px;
        }

        .comments-list {
            list-style: none;
            padding: 0;
        }

        .comment-item {
            padding: 18px;
            margin-bottom: 20px;
            background-color: white;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border-left: 3px solid var(--primary);
        }

        .comment-user {
            font-weight: 600;
            margin-bottom: 5px;
        }

        .comment-time {
            font-size: 0.85rem;
            color: var(--text-light);
        }

        .comment-text {
            margin: 10px 0;
        }

        .reply-box {
            background-color: #f1f3ff;
            border-left: 3px solid var(--primary);
            padding: 12px;
            border-radius: var(--radius);
            margin-top: 10px;
        }

        .reply-box small {
            color: var(--text-light);
            font-size: 0.8rem;
        }

        .reply-form {
            margin-top: 10px;
        }

        .reply-form textarea {
            width: 100%;
            padding: 10px;
            font-size: 14px;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            resize: vertical;
            min-height: 60px;
        }

        .reply-form button {
            margin-top: 6px;
            padding: 8px 14px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            font-size: 14px;
        }

        .reply-form button:hover {
            background-color: var(--primary-hover);
        }

        .btn-back {
            margin-top: 25px;
            display: inline-block;
            background-color: var(--primary);
            color: white;
            padding: 10px 18px;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 500;
        }

        .btn-back:hover {
            background-color: var(--primary-hover);
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="header-title">Laporan Feedback</h1>
        <div class="profile-section">
            <div class="profile-info">
                <div class="profile-pic"><?= strtoupper(substr($_SESSION['user']['username'], 0, 1)) ?></div>
                <span class="username"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <h2><?= htmlspecialchars($buku['judul']) ?></h2>

        <div class="info-box">
            <p><strong>Total Like:</strong> <?= $total_like ?></p>
            <p><strong>Rata-rata Rating:</strong> <?= $rata_rating ?></p>
        </div>

        <h3>Komentar Pengguna</h3>
        <ul class="comments-list">
            <?php if ($komentar->num_rows > 0): ?>
                <?php while ($k = $komentar->fetch_assoc()): ?>
                    <li class="comment-item">
                        <div class="comment-user"><?= htmlspecialchars($k['username']) ?></div>
                        <div class="comment-time"><?= $k['waktu'] ?></div>
                        <div class="comment-text"><?= htmlspecialchars($k['isi']) ?></div>

                        <!-- Tampilkan balasan -->
                        <?php if (isset($balasan[$k['id']])): ?>
                            <?php foreach ($balasan[$k['id']] as $b): ?>
                                <div class="reply-box">
                                    <strong>Admin</strong>
                                    <p><?= htmlspecialchars($b['isi']) ?></p>
                                    <small><?= $b['waktu'] ?></small>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <!-- Form Balas -->
                        <form class="reply-form" method="POST" action="balas_komentar.php">
                            <input type="hidden" name="id_komentar" value="<?= $k['id'] ?>">
                            <input type="hidden" name="id_buku" value="<?= $id_buku ?>">
                            <textarea name="isi" placeholder="Balas komentar ini..." required></textarea>
                            <button type="submit">Kirim Balasan</button>
                        </form>
                    </li>
                <?php endwhile; ?>
            <?php else: ?>
                <li class="comment-item">Belum ada komentar.</li>
            <?php endif; ?>
        </ul>

        <a href="admin_dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
    </div>
</body>
</html>
