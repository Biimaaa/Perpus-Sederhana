<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['username'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (isset($_POST['upload'])) {
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $tahun = $_POST['tahun'];
    $genre = $_POST['genre'];

    $file = $_FILES['file']['name'];
    $cover = $_FILES['cover']['name'];
    $file_tmp = $_FILES['file']['tmp_name'];
    $cover_tmp = $_FILES['cover']['tmp_name'];

    $target_dir = "uploads/";
    $file_path = $target_dir . basename($file);
    $cover_path = $target_dir . basename($cover);

    move_uploaded_file($file_tmp, $file_path);
    move_uploaded_file($cover_tmp, $cover_path);

    $stmt = $conn->prepare("INSERT INTO buku (judul, pengarang, tahun, genre, file, cover) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisss", $judul, $pengarang, $tahun, $genre, $file, $cover);
    $stmt->execute();

    header("Location: admin_dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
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
        .upload-form {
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

        /* File Upload Styling */
        .file-upload {
            position: relative;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .file-upload-label {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px;
            background-color: var(--primary-light);
            border-radius: var(--radius);
            color: var(--primary);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            border: 1px dashed var(--primary);
        }

        .file-upload-label:hover {
            background-color: rgba(67, 97, 238, 0.1);
        }

        .file-upload-label svg {
            width: 18px;
            height: 18px;
        }

        .file-upload-input {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }

        .file-name {
            font-size: 13px;
            color: var(--text-light);
            margin-top: 4px;
            display: none;
        }

        /* Submit Button */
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
        <h1 class="header-title">Tambah Buku Baru</h1>
        <a href="admin_dashboard.php" class="back-btn">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            Kembali ke Dashboard
        </a>
    </header>

    <div class="container">
        <form class="upload-form" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="judul">Judul Buku</label>
                <input type="text" id="judul" name="judul" class="form-control" placeholder="Masukkan judul buku" required>
            </div>
            
            <div class="form-group">
                <label for="pengarang">Pengarang</label>
                <input type="text" id="pengarang" name="pengarang" class="form-control" placeholder="Nama pengarang" required>
            </div>
            
            <div class="form-group">
                <label for="tahun">Tahun Terbit</label>
                <input type="number" id="tahun" name="tahun" class="form-control" placeholder="Tahun terbit" required>
            </div>
            
            <div class="form-group">
                <label for="genre">Genre</label>
                <input type="text" id="genre" name="genre" class="form-control" placeholder="Genre buku" required>
            </div>
            
            <div class="form-group file-upload">
                <label>Cover Buku</label>
                <label for="cover" class="file-upload-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    Pilih File Cover
                </label>
                <input type="file" id="cover" name="cover" class="file-upload-input" accept="image/*" required>
                <span class="file-name" id="cover-name"></span>
            </div>
            
            <div class="form-group file-upload">
                <label>File Buku (PDF)</label>
                <label for="file" class="file-upload-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                        <polyline points="17 8 12 3 7 8"></polyline>
                        <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                    Pilih File PDF
                </label>
                <input type="file" id="file" name="file" class="file-upload-input" accept="application/pdf" required>
                <span class="file-name" id="file-name"></span>
            </div>
            
            <button type="submit" name="upload" class="submit-btn">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="17 8 12 3 7 8"></polyline>
                    <line x1="12" y1="3" x2="12" y2="15"></line>
                </svg>
                Upload Buku
            </button>
        </form>
    </div>

    <script>
        // Show selected file names
        document.getElementById('cover').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Belum memilih file';
            const fileNameElement = document.getElementById('cover-name');
            fileNameElement.textContent = fileName;
            fileNameElement.style.display = 'block';
        });

        document.getElementById('file').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name || 'Belum memilih file';
            const fileNameElement = document.getElementById('file-name');
            fileNameElement.textContent = fileName;
            fileNameElement.style.display = 'block';
        });
    </script>
</body>
</html>