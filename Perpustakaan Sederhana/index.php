<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

$search = isset($_GET['search']) ? $_GET['search'] : '';
$genre = isset($_GET['genre']) ? $_GET['genre'] : '';
$pesan = ''; 
$query = "SELECT * FROM buku WHERE 1";
if (!empty($search)) {
    $search = $conn->real_escape_string($search);
    $query .= " AND judul LIKE '%$search%'";
}
if (!empty($genre)) {
    $genre = $conn->real_escape_string($genre);
    $query .= " AND genre = '$genre'";
}

$genres = $conn->query("SELECT DISTINCT genre FROM buku");
$buku = $conn->query($query);

if ($buku->num_rows === 0 && (!empty($search) || !empty($genre))) {
    $pesan = "Buku tidak ditemukan dengan kriteria pencarian Anda.";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #4361ee;
        --primary-hover: #3a56d4;
        --primary-light: rgba(67, 97, 238, 0.1);
        --secondary: #f8fafc;
        --success: #06d6a0;
        --error: #ef476f;
        --text: #1a1a2e;
        --text-light: #6c757d;
        --border: rgba(0, 0, 0, 0.08);
        --glass: rgba(255, 255, 255, 0.9);
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1), 0 5px 10px rgba(0, 0, 0, 0.08);
        --shadow-inset: inset 0 2px 4px 0 rgba(0, 0, 0, 0.05);
        --radius-sm: 0.375rem;
        --radius: 0.5rem;
        --radius-lg: 0.75rem;
        --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        color: var(--text);
        line-height: 1.6;
        min-height: 100vh;
        background-attachment: fixed;
    }

    /* Header Styles */
    header {
        position: sticky;
        top: 0;
        padding: 1rem 2rem;
        background: var(--glass);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
        border-bottom: 1px solid rgba(255, 255, 255, 0.18);
    }

    .header-content {
        width: 100%;
        max-width: 1200px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
    }

    .judul-ketik {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--primary);
        text-align: center;
        background: linear-gradient(to right, var(--primary), #4895ef);
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        opacity: 0;
        transform: translateY(-10px);
        animation: fadeInDown 0.5s ease-out forwards;
    }

    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Profile Dropdown */
    .dropdown-profil {
        position: relative;
    }

    .profil-btn {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: var(--glass);
        color: var(--primary);
        border: none;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        border-radius: var(--radius-lg);
        cursor: pointer;
        font-weight: 600;
        transition: var(--transition);
        box-shadow: var(--shadow-sm);
        backdrop-filter: blur(5px);
    }

    .profil-btn:hover {
        background: rgba(255, 255, 255, 0.95);
        box-shadow: var(--shadow);
    }

    .profil-btn i {
        transition: var(--transition);
    }

    .profil-btn.active i {
        transform: rotate(180deg);
    }

    .profil-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: var(--primary);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
    }

    .profil-menu {
        position: absolute;
        top: calc(100% + 0.5rem);
        left: 0;
        background: var(--glass);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        padding: 1.25rem;
        min-width: 240px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(-10px);
        transition: var(--transition);
        z-index: 1000;
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .profil-menu.active {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .profil-menu p {
        margin-bottom: 1rem;
        font-size: 0.875rem;
        color: var(--text);
    }

    .profil-menu p strong {
        color: var(--primary);
    }

    .profil-menu a {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: linear-gradient(to right, var(--primary), #4895ef);
        color: white;
        padding: 0.75rem;
        border-radius: var(--radius-sm);
        text-decoration: none;
        font-size: 0.875rem;
        font-weight: 500;
        transition: var(--transition);
        box-shadow: 0 4px 6px rgba(67, 97, 238, 0.2);
    }

    .profil-menu a:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(67, 97, 238, 0.25);
    }

    /* WhatsApp Button */
    .wa-btn {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: linear-gradient(to right, #25D366, #128C7E);
        color: white;
        padding: 0.75rem 1.25rem;
        text-decoration: none;
        border-radius: var(--radius-lg);
        font-weight: 600;
        transition: var(--transition);
        box-shadow: 0 4px 6px rgba(37, 211, 102, 0.2);
        position: relative;
        overflow: hidden;
    }

    .wa-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(37, 211, 102, 0.25);
    }

    .wa-btn::after {
        position: absolute;
        top: -100%;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.1);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: var(--transition);
    }

    .wa-btn:hover::after {
        top: 0;
    }

    /* Main Container */
    .container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    /* Search Card */
    .search-card {
        background: var(--glass);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        padding: 1.75rem;
        margin-bottom: 2rem;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .search-form {
        display: flex;
        flex-wrap: wrap;
        gap: 1.25rem;
        align-items: center;
    }

    .search-group {
        flex: 1;
        min-width: 250px;
        position: relative;
    }

    .search-group i {
        position: absolute;
        left: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--text-light);
        z-index: 2;
    }

    .search-input {
        width: 100%;
        padding: 0.875rem 1.25rem 0.875rem 3rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        font-size: 0.9375rem;
        transition: var(--transition);
        background: rgba(255, 255, 255, 0.7);
        box-shadow: var(--shadow-inset);
        position: relative;
    }

    .search-input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-light), var(--shadow-inset);
        background: white;
    }

    .genre-select {
        flex: 0 0 220px;
        min-width: 220px;
        padding: 0.875rem 1.25rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        font-size: 0.9375rem;
        transition: var(--transition);
        appearance: none;
        background: rgba(255, 255, 255, 0.7);
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%2364748b' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px 12px;
    }

    .genre-select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-light);
        background: white;
    }

    .search-btn {
        flex: 0 0 auto;
        padding: 0.875rem 1.75rem;
        background: linear-gradient(to right, var(--primary), #4895ef);
        color: white;
        border: none;
        border-radius: var(--radius-lg);
        font-size: 0.9375rem;
        font-weight: 600;
        cursor: pointer;
        transition: var(--transition);
        display: flex;
        align-items: center;
        gap: 0.75rem;
        box-shadow: 0 4px 6px rgba(67, 97, 238, 0.2);
    }

    .search-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(67, 97, 238, 0.25);
    }

    .search-btn:active {
        transform: translateY(0);
    }

    /* Book Grid */
    .buku-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1.75rem;
    }

    .buku-card {
        background: var(--glass);
        border-radius: var(--radius-lg);
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: var(--transition);
        display: flex;
        flex-direction: column;
        opacity: 0;
        animation: fadeInUp 0.5s ease-out forwards;
        animation-delay: calc(var(--delay) * 0.1s);
        backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .buku-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.12);
    }

    .buku-cover {
        width: 100%;
        height: 280px;
        object-fit: cover;
        border-radius: var(--radius-lg) var(--radius-lg) 0 0;
        transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
    }

    .buku-card:hover .buku-cover {
        transform: scale(1.05);
    }

    .buku-content {
        padding: 1.25rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        background: rgba(255, 255, 255, 0.7);
    }

    .buku-judul {
        font-size: 1.0625rem;
        font-weight: 600;
        margin-bottom: 0.5rem;
        color: var(--text);
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
        min-height: 3.25em;
        line-height: 1.4;
    }

    .buku-pengarang {
        color: var(--text-light);
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .buku-actions {
        margin-top: auto;
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .buku-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        padding: 0.75rem;
        border-radius: var(--radius-sm);
        font-size: 0.875rem;
        font-weight: 500;
        text-decoration: none;
        transition: var(--transition);
    }

    .buku-btn-primary {
        background: linear-gradient(to right, var(--primary), #4895ef);
        color: white;
        box-shadow: 0 2px 4px rgba(67, 97, 238, 0.2);
    }

    .buku-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(67, 97, 238, 0.3);
    }

    .buku-btn-secondary {
        background: rgba(255, 255, 255, 0.9);
        color: var(--primary);
        border: 1px solid var(--border);
    }

    .buku-btn-secondary:hover {
        background: white;
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Empty State */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 3rem 2rem;
        background: var(--glass);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }
    
    .empty-state i {
        font-size: 3.5rem;
        color: var(--primary);
        margin-bottom: 1.5rem;
        opacity: 0.8;
    }
    
    .empty-state h3 {
        color: var(--text);
        margin-bottom: 0.75rem;
        font-size: 1.5rem;
        font-weight: 600;
    }
    
    .empty-state p {
        color: var(--text-light);
        margin-bottom: 1.5rem;
        font-size: 1rem;
        max-width: 400px;
        margin-left: auto;
        margin-right: auto;
    }
    
    .reset-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        background: linear-gradient(to right, var(--primary), #4895ef);
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: var(--radius-lg);
        text-decoration: none;
        font-weight: 500;
        transition: var(--transition);
        box-shadow: 0 4px 6px rgba(67, 97, 238, 0.2);
    }
    
    .reset-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(67, 97, 238, 0.25);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        header {
            padding: 0.75rem 1rem;
        }

        .header-content {
            flex-direction: column;
            gap: 1rem;
        }

        .judul-ketik {
            order: -1;
            width: 100%;
            font-size: 1.5rem;
        }

        .dropdown-profil {
            align-self: flex-start;
        }

        .wa-btn {
            align-self: flex-end;
        }

        .container {
            padding: 0 1rem;
            margin: 1.5rem 0;
        }

        .search-card {
            padding: 1.25rem;
        }

        .search-form {
            flex-direction: column;
        }

        .search-group, .genre-select {
            width: 100%;
            min-width: 100%;
        }

        .buku-container {
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 1.25rem;
        }

        .buku-cover {
            height: 220px;
        }
    }

    @media (max-width: 480px) {
        .buku-container {
            grid-template-columns: 1fr;
        }

        .buku-card {
            max-width: 280px;
            margin: 0 auto;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        * {
            animation: none !important;
            transition: none !important;
        }
    }
</style>
</head>
<body>

<header>
    <div class="header-content">
        <div class="dropdown-profil">
            <button id="profilBtn" class="profil-btn">
                <i class="fas fa-user"></i>
                <span>Profil</span>
                <i class="fas fa-chevron-down"></i>
            </button>
            <div id="profilMenu" class="profil-menu">
                <p><strong>Username:</strong> <?= htmlspecialchars($_SESSION['user']['username']) ?></p>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>

        <h1 class="judul-ketik">Digital Library</h1>

        <a href="https://wa.me/6282280678290?text=Halo%20admin,%20saya%20ingin%20request%20buku"
           class="wa-btn" target="_blank">
            <i class="fab fa-whatsapp"></i>
            <span>Request</span>
        </a>
    </div>
</header>

<div class="container">
    <div class="search-card">
        <form method="GET" class="search-form">
            <div class="search-group">
                <i class="fas fa-search"></i>
                <input type="text" name="search" class="search-input" placeholder="Cari buku..." value="<?= isset($search) ? htmlspecialchars($search) : '' ?>">
            </div>
            
            <select name="genre" class="genre-select">
                <option value="">Semua Genre</option>
                <?php while ($g = $genres->fetch_assoc()): ?>
                    <option value="<?= htmlspecialchars($g['genre']) ?>" <?= isset($genre) && $genre == $g['genre'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($g['genre']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <button type="submit" class="search-btn">
                <i class="fas fa-search"></i>
                <span>Cari</span>
            </button>
        </form>
    </div>

    <div class="buku-container">
        <?php if ($buku->num_rows > 0): ?>
            <?php 
            $delay = 0;
            while ($b = $buku->fetch_assoc()): 
                $delay++;
            ?>
                <div class="buku-card" style="--delay: <?= $delay ?>">
                    <img src="uploads/<?= htmlspecialchars($b['cover']) ?>" alt="cover" class="buku-cover">
                    <div class="buku-content">
                        <h3 class="buku-judul" title="<?= htmlspecialchars($b['judul']) ?>"><?= htmlspecialchars($b['judul']) ?></h3>
                        <p class="buku-pengarang"><?= htmlspecialchars($b['pengarang']) ?></p>
                        <div class="buku-actions">
                            <a href="detail_buku.php?id=<?= $b['id'] ?>" class="buku-btn buku-btn-primary">
                                <i class="fas fa-info-circle"></i>
                                <span>Detail</span>
                            </a>
                            <a href="read_buku.php?file=<?= urlencode($b['file']) ?>" class="buku-btn buku-btn-secondary">
                                <i class="fas fa-book-open"></i>
                                <span>Baca</span>
                            </a>
                            <a href="uploads/<?= urlencode($b['file']) ?>" download class="buku-btn buku-btn-secondary">
                                <i class="fas fa-download"></i>
                                <span>Download</span>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php elseif (!empty($pesan)): ?>
            <div class="empty-state">
                <i class="fas fa-book-open"></i>
                <h3><?= htmlspecialchars($pesan) ?></h3>
                <p>Coba gunakan kata kunci lain atau filter yang berbeda</p>
                <a href="index.php" class="reset-btn">
                    <i class="fas fa-undo"></i>
                    <span>Reset Pencarian</span>
                </a>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-book"></i>
                <h3>Belum ada buku tersedia</h3>
                <p>Silakan hubungi admin untuk menambahkan buku baru</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
const profilBtn = document.getElementById('profilBtn');
const profilMenu = document.getElementById('profilMenu');

profilBtn.addEventListener('click', function (e) {
    e.stopPropagation();
    this.classList.toggle('active');
    profilMenu.classList.toggle('active');
});

window.addEventListener('click', function () {
    profilBtn.classList.remove('active');
    profilMenu.classList.remove('active');
});


const teks = "Digital Library";
let i = 0;
const judul = document.querySelector(".judul-ketik");
judul.innerHTML = "";

function ketik() {
    if (i < teks.length) {
        judul.innerHTML += teks.charAt(i);
        i++;
        setTimeout(ketik, 100);
    }
}
ketik();
</script>

</body>
</html>