<?php
session_start();
include 'db.php'; 

if (!isset($_SESSION['user']) || !isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit;
}

$id_user = (int)$_SESSION['user']['id'];
$id_buku = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id_buku <= 0) {
    die("ID buku tidak valid.");
}

$stmt = $conn->prepare("SELECT * FROM buku WHERE id = ?");
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$result = $stmt->get_result();
$buku = $result->fetch_assoc();

if (!$buku) {
    die("Buku tidak ditemukan.");
}


$stmt = $conn->prepare("SELECT komentar.*, user.username FROM komentar JOIN user ON komentar.id_user = user.id WHERE id_buku = ? ORDER BY waktu DESC");
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$komentar = $stmt->get_result();


$stmt = $conn->prepare("SELECT b.*, u.username AS admin_username FROM balasan_komentar b JOIN user u ON b.id_admin = u.id WHERE b.id_komentar IN (SELECT id FROM komentar WHERE id_buku = ?)");
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$balasan_result = $stmt->get_result();

$balasan = [];
while ($row = $balasan_result->fetch_assoc()) {
    $balasan[$row['id_komentar']][] = $row;
}

// Check if user liked the book
$stmt = $conn->prepare("SELECT * FROM like_buku WHERE id_user = ? AND id_buku = ?");
$stmt->bind_param("ii", $id_user, $id_buku);
$stmt->execute();
$cek_like = $stmt->get_result()->num_rows > 0;

// Check user rating
$stmt = $conn->prepare("SELECT * FROM rating WHERE id_user = ? AND id_buku = ?");
$stmt->bind_param("ii", $id_user, $id_buku);
$stmt->execute();
$cek_rating = $stmt->get_result()->fetch_assoc();

// Get average rating
$stmt = $conn->prepare("SELECT AVG(nilai) as rata2, COUNT(*) as total FROM rating WHERE id_buku = ?");
$stmt->bind_param("i", $id_buku);
$stmt->execute();
$rating_data = $stmt->get_result()->fetch_assoc();
$rata_rating = $rating_data['rata2'] ? round($rating_data['rata2'], 1) : 0;
$total_rating = $rating_data['total'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Detail Buku - Digital Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
    :root {
      --primary: #4361ee;
      --primary-light: #eef3ff;
      --primary-dark: #3a56d4;
      --primary-extra-light: #f8faff;
      --accent: #4895ef;
      --text: #1a1a2e;
      --text-light: #6c757d;
      --text-lighter: #a8a8a8;
      --bg: #f5f7ff;
      --bg-light: #ffffff;
      --border: rgba(67, 97, 238, 0.15);
      --shadow-sm: 0 1px 3px rgba(67, 97, 238, 0.05);
      --shadow: 0 4px 20px rgba(67, 97, 238, 0.12);
      --shadow-lg: 0 15px 40px rgba(67, 97, 238, 0.15);
      --radius-sm: 8px;
      --radius: 12px;
      --radius-lg: 16px;
      --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--bg);
      color: var(--text);
      line-height: 1.6;
      padding: 20px;
      min-height: 100vh;
    }

    /* Layout */
    .buku-detail-container {
      max-width: 1200px;
      margin: 0 auto;
      background: var(--bg-light);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow);
      overflow: hidden;
    }

    .buku-detail-header {
      background: linear-gradient(135deg, var(--primary), var(--accent));
      padding: 1.5rem;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .back-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(255, 255, 255, 0.15);
      color: white;
      padding: 0.75rem 1.25rem;
      border-radius: var(--radius-sm);
      text-decoration: none;
      font-weight: 500;
      transition: var(--transition);
      backdrop-filter: blur(5px);
      border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .back-btn:hover {
      background: rgba(255, 255, 255, 0.25);
      transform: translateY(-2px);
    }

    /* Book Content */
    .buku-content {
      display: flex;
      flex-wrap: wrap;
      padding: 2rem;
      gap: 2rem;
    }

    .buku-cover-container {
      flex: 0 0 280px;
      position: relative;
      border-radius: var(--radius);
      overflow: hidden;
      box-shadow: var(--shadow-lg);
      height: 400px;
    }

    .buku-cover {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.5s ease;
    }

    .buku-cover-container:hover .buku-cover {
      transform: scale(1.03);
    }

    .buku-info {
      flex: 1;
      min-width: 300px;
    }

    .buku-title {
      font-size: 2rem;
      margin-bottom: 1rem;
      color: var(--primary);
      font-weight: 700;
      line-height: 1.2;
    }

    .buku-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 1.5rem;
      margin-bottom: 1.5rem;
    }

    .meta-item {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--text-light);
    }

    .meta-item i {
      color: var(--primary);
    }

    .rating-container {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 1.5rem;
    }

    .rating-stars {
      color: #ffc107;
      font-size: 1.25rem;
    }

    .rating-text {
      font-weight: 500;
      color: var(--text-light);
    }

    /* Actions */
    .actions-container {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin: 2rem 0;
    }

    .action-btn {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 0.875rem 1.5rem;
      border-radius: var(--radius-sm);
      font-weight: 500;
      text-decoration: none;
      transition: var(--transition);
      cursor: pointer;
      border: none;
    }

    .action-btn-primary {
      background: linear-gradient(to right, var(--primary), var(--accent));
      color: white;
      box-shadow: 0 4px 12px rgba(67, 97, 238, 0.25);
    }

    .action-btn-primary:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(67, 97, 238, 0.35);
    }

    .action-btn-outline {
      background: white;
      color: var(--primary);
      border: 1px solid var(--primary);
    }

    .action-btn-outline:hover {
      background: var(--primary-light);
      transform: translateY(-3px);
      box-shadow: 0 4px 12px rgba(67, 97, 238, 0.15);
    }

    .rating-form {
      display: flex;
      align-items: center;
      gap: 1rem;
      margin-top: 1rem;
    }

    .rating-select {
      padding: 0.75rem 1rem;
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      background: white;
      font-size: 1rem;
      color: var(--text);
      transition: var(--transition);
    }

    .rating-select:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px var(--primary-light);
    }

    /* Comment Section */
    .comment-section {
      padding: 2rem;
      background: var(--primary-extra-light);
      border-top: 1px solid var(--border);
    }

    .section-title {
      font-size: 1.5rem;
      margin-bottom: 1.5rem;
      color: var(--primary);
      position: relative;
      padding-bottom: 0.5rem;
    }

    .section-title::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 60px;
      height: 3px;
      background: linear-gradient(to right, var(--primary), var(--accent));
      border-radius: 3px;
    }

    .comment-form {
      margin-bottom: 2rem;
    }

    .comment-textarea {
      width: 100%;
      padding: 1rem;
      border: 1px solid var(--border);
      border-radius: var(--radius-sm);
      margin-bottom: 1rem;
      resize: vertical;
      min-height: 120px;
      font-family: inherit;
      transition: var(--transition);
      background: white;
    }

    .comment-textarea:focus {
      outline: none;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px var(--primary-light);
    }

    .comments-list {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .comment-card {
      background: white;
      padding: 1.5rem;
      border-radius: var(--radius);
      box-shadow: var(--shadow-sm);
      transition: var(--transition);
    }

    .comment-card:hover {
      transform: translateY(-3px);
      box-shadow: var(--shadow);
    }

    .comment-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 0.75rem;
    }

    .comment-author {
      font-weight: 600;
      color: var(--primary);
    }

    .comment-time {
      font-size: 0.875rem;
      color: var(--text-lighter);
    }

    .comment-content {
      color: var(--text-light);
      line-height: 1.6;
      margin-bottom: 1rem;
    }

    .admin-reply {
      background: var(--primary-light);
      padding: 1.25rem;
      border-left: 3px solid var(--primary);
      border-radius: 0 var(--radius-sm) var(--radius-sm) 0;
      margin-top: 1rem;
      position: relative;
    }

    .admin-reply::before {
      content: 'Admin';
      position: absolute;
      top: -10px;
      left: 15px;
      background: var(--primary);
      color: white;
      font-size: 0.75rem;
      padding: 2px 8px;
      border-radius: 10px;
      font-weight: 500;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
      .buku-cover-container {
        flex: 0 0 240px;
        height: 360px;
      }
    }

    @media (max-width: 768px) {
      .buku-content {
        flex-direction: column;
        padding: 1.5rem;
      }
      
      .buku-cover-container {
        margin: 0 auto;
        width: 100%;
        max-width: 280px;
      }
      
      .buku-title {
        font-size: 1.75rem;
      }
    }

    @media (max-width: 576px) {
      .buku-detail-header {
        padding: 1rem;
      }
      
      .buku-content {
        padding: 1rem;
      }
      
      .actions-container {
        flex-direction: column;
      }
      
      .action-btn {
        justify-content: center;
      }
      
      .rating-form {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .comment-card {
      animation: fadeIn 0.3s ease forwards;
    }

    /* Floating notification */
    .notification {
      position: fixed;
      bottom: 2rem;
      right: 2rem;
      background: white;
      color: var(--text);
      padding: 1rem 1.5rem;
      border-radius: var(--radius);
      box-shadow: var(--shadow-lg);
      transform: translateY(100px);
      opacity: 0;
      transition: var(--transition);
      z-index: 1000;
      display: flex;
      align-items: center;
      gap: 1rem;
      border-left: 4px solid var(--primary);
    }

    .notification.show {
      transform: translateY(0);
      opacity: 1;
    }

    .notification i {
      color: var(--primary);
      font-size: 1.5rem;
    }
    </style>
</head>
<body>
<div class="buku-detail-container">
    <div class="buku-detail-header">
        <a href="index.php" class="back-btn">
            <i class="fas fa-arrow-left"></i>
            <span>Kembali</span>
        </a>
        <h1>Detail Buku</h1>
    </div>

    <div class="buku-content">
        <div class="buku-cover-container">
            <img src="uploads/<?= htmlspecialchars($buku['cover']) ?>" alt="Cover Buku" class="buku-cover">
        </div>
        
        <div class="buku-info">
            <h1 class="buku-title"><?= htmlspecialchars($buku['judul']) ?></h1>
            
            <div class="buku-meta">
                <div class="meta-item">
                    <i class="fas fa-user-edit"></i>
                    <span><?= htmlspecialchars($buku['pengarang']) ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span><?= $buku['tahun'] ?></span>
                </div>
                <div class="meta-item">
                    <i class="fas fa-tag"></i>
                    <span><?= htmlspecialchars($buku['genre']) ?></span>
                </div>
            </div>
            
            <div class="rating-container">
                <div class="rating-stars">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <?php if ($i <= floor($rata_rating)): ?>
                            <i class="fas fa-star"></i>
                        <?php elseif ($i == ceil($rata_rating) && $rata_rating - floor($rata_rating) >= 0.5): ?>
                            <i class="fas fa-star-half-alt"></i>
                        <?php else: ?>
                            <i class="far fa-star"></i>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
                <span class="rating-text"><?= $rata_rating ?> (<?= $total_rating ?> rating)</span>
            </div>
            
            <div class="actions-container">
                <a href="read_buku.php?file=<?= urlencode($buku['file']) ?>" target="_blank" class="action-btn action-btn-primary">
                    <i class="fas fa-book-open"></i>
                    <span>Baca Buku</span>
                </a>
                <a href="uploads/<?= urlencode($buku['file']) ?>" download class="action-btn action-btn-outline">
                    <i class="fas fa-download"></i>
                    <span>Download</span>
                </a>
                
                <form action="like.php" method="POST" style="display: contents;">
                    <input type="hidden" name="id_buku" value="<?= $buku['id'] ?>">
                    <button type="submit" class="action-btn action-btn-outline">
                        <?php if ($cek_like): ?>
                            <i class="fas fa-heart" style="color: #ef476f;"></i>
                            <span>Unlike</span>
                        <?php else: ?>
                            <i class="far fa-heart"></i>
                            <span>Like</span>
                        <?php endif; ?>
                    </button>
                </form>
            </div>
            
            <form action="rating.php" method="POST">
                <input type="hidden" name="id_buku" value="<?= $buku['id'] ?>">
                <?php if (!$cek_rating): ?>
                    <div class="rating-form">
                        <select name="nilai" class="rating-select" required>
                            <option value="">Beri Rating</option>
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <option value="<?= $i ?>"><?= str_repeat('⭐', $i) ?> (<?= $i ?>)</option>
                            <?php endfor; ?>
                        </select>
                        <button type="submit" class="action-btn action-btn-primary">
                            <i class="fas fa-paper-plane"></i>
                            <span>Kirim</span>
                        </button>
                    </div>
                <?php else: ?>
                    <div class="rating-form">
                        <span style="color: var(--text-light);">Rating Anda: <?= str_repeat('⭐', $cek_rating['nilai']) ?> (<?= $cek_rating['nilai'] ?>)</span>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>
    
    <div class="comment-section">
        <h2 class="section-title">Komentar</h2>
        
        <form method="POST" action="komentar.php" class="comment-form">
            <input type="hidden" name="id_buku" value="<?= $buku['id'] ?>">
            <textarea name="isi" class="comment-textarea" placeholder="Bagikan pendapat Anda tentang buku ini..." required></textarea>
            <button type="submit" class="action-btn action-btn-primary">
                <i class="fas fa-paper-plane"></i>
                <span>Kirim Komentar</span>
            </button>
        </form>
        
        <div class="comments-list">
            <?php if ($komentar->num_rows > 0): ?>
                <?php while ($k = $komentar->fetch_assoc()): ?>
                    <div class="comment-card">
                        <div class="comment-header">
                            <span class="comment-author"><?= htmlspecialchars($k['username']) ?></span>
                            <span class="comment-time"><?= date('d M Y H:i', strtotime($k['waktu'])) ?></span>
                        </div>
                        <p class="comment-content"><?= htmlspecialchars($k['isi']) ?></p>
                        
                        <?php if (isset($balasan[$k['id']])): ?>
                            <?php foreach ($balasan[$k['id']] as $b): ?>
                                <div class="admin-reply">
                                    <div class="comment-header">
                                        <span class="comment-author"><?= htmlspecialchars($b['admin_username']) ?></span>
                                        <span class="comment-time"><?= date('d M Y H:i', strtotime($b['waktu'])) ?></span>
                                    </div>
                                    <p class="comment-content"><?= htmlspecialchars($b['isi']) ?></p>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="comment-card" style="text-align: center; padding: 2rem;">
                    <i class="far fa-comment-dots" style="font-size: 2rem; color: var(--text-lighter); margin-bottom: 1rem;"></i>
                    <p style="color: var(--text-light);">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div id="notification" class="notification">
    <i class="fas fa-check-circle"></i>
    <span id="notification-message">Aksi berhasil dilakukan!</span>
</div>

<script>
// Notification system
function showNotification(message) {
    const notification = document.getElementById('notification');
    const messageEl = document.getElementById('notification-message');
    
    messageEl.textContent = message;
    notification.classList.add('show');
    
    setTimeout(() => {
        notification.classList.remove('show');
    }, 3000);
}

// Check for URL parameters to show notifications
document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    
    if (urlParams.has('comment_success')) {
        showNotification('Komentar berhasil dikirim!');
    } else if (urlParams.has('rating_success')) {
        showNotification('Rating berhasil dikirim!');
    } else if (urlParams.has('like_success')) {
        showNotification('Like berhasil diperbarui!');
    }
});

// Smooth scroll for comment form
document.querySelector('.comment-form textarea').addEventListener('focus', function() {
    this.scrollIntoView({ behavior: 'smooth', block: 'center' });
});
</script>
</body>
</html>