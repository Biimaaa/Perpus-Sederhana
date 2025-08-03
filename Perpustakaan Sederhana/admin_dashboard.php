<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$search = $_GET['search'] ?? '';
$genre = $_GET['genre'] ?? '';

$query = "
    SELECT b.*, 
        (SELECT COUNT(*) FROM komentar WHERE komentar.id_buku = b.id) AS total_komentar,
        (SELECT COUNT(*) FROM like_buku WHERE like_buku.id_buku = b.id) AS total_like,
        (SELECT ROUND(AVG(nilai), 1) FROM rating WHERE rating.id_buku = b.id) AS rata_rating
    FROM buku b
    WHERE 1=1
";

if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $query .= " AND b.judul LIKE '%$search%'";
}

if (!empty($genre)) {
    $genre = $conn->real_escape_string($genre);
    $query .= " AND b.genre = '$genre'";
}

$buku = $conn->query($query);
$genres = $conn->query("SELECT DISTINCT genre FROM buku");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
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
    }

    /* Header with Profile */
    .header {
        background-color: white;
        padding: 15px 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--shadow);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .header-title {
        color: var(--primary);
        font-size: 1.5rem;
        font-weight: 600;
        margin: 0;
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
        font-size: 14px;
    }

    .username {
        font-weight: 500;
        color: var(--text);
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
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .logout-btn:hover {
        background-color: var(--primary-hover);
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
    }

    /* Main Container */
    .container {
        max-width: 1200px;
        margin: 30px auto;
        padding: 30px;
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        animation: fadeIn 0.4s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Search & Filter Form */
    .search-form {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 25px;
        align-items: center;
    }

    .search-form input, 
    .search-form select {
        padding: 10px 14px;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        font-size: 14px;
        transition: var(--transition);
        min-width: 200px;
        background-color: var(--secondary);
    }

    .search-form input:focus, 
    .search-form select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        background-color: white;
    }

    .search-btn {
        padding: 10px 18px;
        background-color: var(--primary);
        color: white;
        border: none;
        border-radius: var(--radius);
        cursor: pointer;
        font-weight: 500;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .search-btn:hover {
        background-color: var(--primary-hover);
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
    }

    /* Action Buttons */
    .add-book-btn {
        background-color: var(--primary);
        color: white;
        padding: 10px 18px;
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: var(--transition);
        margin-bottom: 20px;
    }

    .add-book-btn:hover {
        background-color: var(--primary-hover);
        box-shadow: var(--shadow-hover);
        transform: translateY(-2px);
    }

    /* Book Table */
    .book-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
        box-shadow: var(--shadow);
        border-radius: var(--radius);
        overflow: hidden;
    }

    .book-table thead {
        background-color: var(--primary);
        color: white;
    }

    .book-table th {
        padding: 15px;
        text-align: left;
        font-weight: 600;
    }

    .book-table td {
        padding: 12px 15px;
        border-bottom: 1px solid var(--border);
        vertical-align: middle;
    }

    .book-table tr:last-child td {
        border-bottom: none;
    }

    .book-table tr:nth-child(even) {
        background-color: var(--secondary);
    }

    .book-table tr:hover {
        background-color: rgba(67, 97, 238, 0.05);
    }

    .book-cover {
        height: 60px;
        width: 45px;
        object-fit: cover;
        border-radius: 4px;
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: var(--transition);
    }

    .book-cover:hover {
        transform: scale(1.05);
        box-shadow: var(--shadow-hover);
    }

    /* Action Buttons in Table */
    .action-btn {
        color: white;
        padding: 8px 12px;
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: var(--transition);
        margin: 2px;
        font-size: 13px;
    }

    .edit-btn {
        background-color: #2196F3;
    }

    .edit-btn:hover {
        background-color: #0b7dda;
        transform: translateY(-2px);
    }

    .delete-btn {
        background-color: #f44336;
    }

    .delete-btn:hover {
        background-color: #da190b;
        transform: translateY(-2px);
    }

    .report-btn {
        background-color: #9C27B0;
    }

    .report-btn:hover {
        background-color: #7b1fa2;
        transform: translateY(-2px);
    }

    /* Empty State */
    .empty-message {
        padding: 20px;
        text-align: center;
        color: var(--text-light);
        font-size: 1.1rem;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding: 20px;
            margin: 20px;
        }
        
        .header {
            padding: 15px 20px;
            flex-direction: column;
            gap: 15px;
        }
        
        .profile-section {
            width: 100%;
            justify-content: space-between;
        }
        
        .search-form {
            flex-direction: column;
            align-items: stretch;
        }
        
        .search-form input, 
        .search-form select, 
        .search-btn {
            width: 100%;
        }
        
        .book-table {
            display: block;
            overflow-x: auto;
        }
        
        .action-btn {
            display: block;
            margin: 5px 0;
            text-align: center;
        }
    }
</style>
</head>
<body>
    <header class="header">
        <h1 class="header-title">Dashboard Admin</h1>
        <div class="profile-section">
            <div class="profile-info">
                <div class="profile-pic">
                    <?= strtoupper(substr($_SESSION['user']['username'], 0, 1)) ?>
                </div>
                <span class="username"><?= htmlspecialchars($_SESSION['user']['username']) ?></span>
            </div>
            <a href="logout.php" class="logout-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                Logout
            </a>
        </div>
    </header>

    <div class="container">
        <form class="search-form" method="GET">
            <input type="text" name="search" placeholder="Cari judul..." value="<?= htmlspecialchars($search) ?>">
            <select name="genre">
                <option value="">Semua Genre</option>
                <?php while ($g = $genres->fetch_assoc()): ?>
                    <option value="<?= $g['genre'] ?>" <?= $genre == $g['genre'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($g['genre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="search-btn">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                Cari
            </button>
        </form>

        <a href="tambah_buku.php" class="add-book-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Tambah Buku
        </a>

        <?php if ($buku->num_rows > 0): ?>
        <table class="book-table">
            <thead>
                <tr>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Pengarang</th>
                    <th>Tahun</th>
                    <th>Genre</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($b = $buku->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <?= !empty($b['cover']) ? "<img src='uploads/" . htmlspecialchars($b['cover']) . "' alt='Cover' class='book-cover'>" : '(tidak ada)' ?>
                        </td>
                        <td><?= htmlspecialchars($b['judul']) ?></td>
                        <td><?= htmlspecialchars($b['pengarang']) ?></td>
                        <td><?= $b['tahun'] ?></td>
                        <td><?= htmlspecialchars($b['genre']) ?></td>
                        <td>
                            <a href="edit_buku.php?id=<?= $b['id'] ?>" class="action-btn edit-btn"> Edit</a>
                            <a href="laporan_feedback.php?id=<?= $b['id'] ?>" class="action-btn report-btn">Laporan</a>
                            <a href="hapus_buku.php?id=<?= $b['id'] ?>" onclick="return confirm('Hapus buku ini?')" class="action-btn delete-btn"> Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
            <p class="empty-message"><strong>Tidak ada buku ditemukan.</strong></p>
        <?php endif; ?>
    </div>
</body>
</html>