<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: admin_dashboard.php");
    exit;
}

$id = intval($_GET['id']);
$buku = $conn->query("SELECT * FROM buku WHERE id = $id")->fetch_assoc();

if (!$buku) {
    echo "Buku tidak ditemukan.";
    exit;
}

if (isset($_POST['update'])) {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $tahun = $_POST['tahun'];
    $genre = $_POST['genre'];

    $file = $buku['file'];
    $cover = $buku['cover'];

    if (!empty($_FILES['file']['name'])) {
        $file = $_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], 'uploads/' . $file);
    }

    if (!empty($_FILES['cover']['name'])) {
        $cover = $_FILES['cover']['name'];
        move_uploaded_file($_FILES['cover']['tmp_name'], 'uploads/' . $cover);
    }

    $stmt = $conn->prepare("UPDATE buku SET judul=?, pengarang=?, tahun=?, genre=?, file=?, cover=? WHERE id=?");
    $stmt->bind_param("ssisssi", $judul, $pengarang, $tahun, $genre, $file, $cover, $id);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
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

        /* Header */
        .header {
            background-color: white;
            padding: 18px 30px;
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

        .back-btn {
            background-color: var(--primary);
            color: white;
            padding: 8px 16px;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .back-btn:hover {
            background-color: var(--primary-hover);
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
        }

        /* Main Container */
        .container {
            max-width: 600px;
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

        /* Form Styling */
        .edit-form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group label {
            font-weight: 500;
            color: var(--text);
        }

        .form-control {
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            font-size: 14px;
            transition: var(--transition);
            background-color: var(--secondary);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
            background-color: white;
        }

        .current-file {
            font-size: 14px;
            color: var(--text-light);
            margin-top: 5px;
        }

        .current-cover {
            width: 100px;
            height: 140px;
            object-fit: cover;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            margin-bottom: 10px;
        }

        .submit-btn {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px;
            border-radius: var(--radius);
            cursor: pointer;
            font-weight: 500;
            font-size: 15px;
            transition: var(--transition);
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .submit-btn:hover {
            background-color: var(--primary-hover);
            box-shadow: var(--shadow-hover);
            transform: translateY(-2px);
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
            
            .back-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <h1 class="header-title">Edit Buku</h1>
        <a href="admin_dashboard.php" class="back-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Dashboard
        </a>
    </header>

    <div class="container">
        <form class="edit-form" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" class="form-control" value="<?= htmlspecialchars($buku['judul']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="pengarang">Pengarang</label>
                <input type="text" id="pengarang" name="pengarang" class="form-control" value="<?= htmlspecialchars($buku['pengarang']) ?>" required>
            </div>
            
            <div class="form-group">
                <label for="tahun">Tahun Terbit</label>
                <input type="number" id="tahun" name="tahun" class="form-control" value="<?= $buku['tahun'] ?>" required>
            </div>
            
            <div class="form-group">
                <label for="genre">Genre</label>
                <input type="text" id="genre" name="genre" class="form-control" value="<?= htmlspecialchars($buku['genre']) ?>" required>
            </div>
            
            <div class="form-group">
                <label>Cover Saat Ini</label>
                <img src="uploads/<?= $buku['cover'] ?>" class="current-cover" alt="Cover Buku">
                <label for="cover">Ubah Cover (opsional)</label>
                <input type="file" id="cover" name="cover" class="form-control" accept="image/*">
            </div>
            
            <div class="form-group">
                <label>File Buku Saat Ini</label>
                <p class="current-file"><?= $buku['file'] ?></p>
                <label for="file">Ubah File Buku (opsional)</label>
                <input type="file" id="file" name="file" class="form-control" accept="application/pdf">
            </div>
            
            <button type="submit" name="update" class="submit-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                    <polyline points="17 21 17 13 7 13 7 21"></polyline>
                    <polyline points="7 3 7 8 15 8"></polyline>
                </svg>
                Simpan Perubahan
            </button>
        </form>
    </div>
</body>
</html>