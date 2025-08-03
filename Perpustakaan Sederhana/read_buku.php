<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['file'])) {
    echo "File tidak ditemukan.";
    exit;
}

$file = basename($_GET['file']);
$path = "uploads/" . $file;

// Validasi apakah file benar-benar ada dan merupakan PDF
if (!file_exists($path) || strtolower(pathinfo($path, PATHINFO_EXTENSION)) !== 'pdf') {
    echo "File tidak tersedia.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Baca Buku</title>
    <link rel="stylesheet" href="style.css">
<style>
    :root {
        --primary: #4f46e5;
        --primary-hover: #4338ca;
        --primary-light: #eef2ff;
        --text: #1f2937;
        --text-light: #6b7280;
        --bg: #f9fafb;
        --header-bg: rgba(255, 255, 255, 0.95);
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        --radius: 8px;
        --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap');

    body {
        margin: 0;
        padding: 0;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        background-color: var(--bg);
        color: var(--text);
        line-height: 1.5;
    }

    /* Header Styling */
    header {
        background-color: var(--header-bg);
        padding: 0.75rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: var(--shadow-sm);
        position: sticky;
        top: 0;
        z-index: 50;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
    }

    header h1 {
        margin: 0;
        color: var(--primary);
        font-size: 1.375rem;
        font-weight: 600;
        letter-spacing: -0.025em;
    }

    .logout-link {
        background-color: var(--primary);
        color: white;
        padding: 0.5rem 1rem;
        border-radius: var(--radius);
        text-decoration: none;
        font-weight: 500;
        font-size: 0.875rem;
        display: inline-flex;
        align-items: center;
        gap: 0.375rem;
        transition: var(--transition);
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }

    .logout-link:hover {
        background-color: var(--primary-hover);
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.3);
    }

    .logout-link:active {
        transform: translateY(0);
    }

    /* PDF Container */
    .pdf-container {
        width: 100%;
        height: calc(100vh - 64px);
        margin: 0;
        padding: 0;
        background-color: #f1f3f4;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    embed {
        border: none;
        width: 100%;
        height: 100%;
        box-shadow: var(--shadow-md);
        transition: var(--transition);
    }

    embed:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        header {
            padding: 0.75rem 1rem;
        }
        
        header h1 {
            font-size: 1.125rem;
        }
        
        .logout-link {
            padding: 0.375rem 0.75rem;
            font-size: 0.8125rem;
        }
    }

    @media (max-width: 480px) {
        header {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
        }
        
        .logout-link {
            width: 100%;
            justify-content: center;
        }
    }
</style>
</head>
<body>
<header>
    <h1>Baca Buku - Digital Library</h1>
    <a href="index.php" class="logout-link">⬅ Kembali</a>
</header>

<div class="pdf-container">
    <embed src="<?= $path ?>" type="application/pdf" width="100%" height="100%">
</div>
</body>
</html>
