<?php
include 'db.php';
session_start();
$error = ''; // Inisialisasi variabel error
$sukses = ''; // Inisialisasi variabel sukses

if (isset($_POST['register'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($username === 'admin') {
        $error = "Username tidak boleh menggunakan 'admin'.";
    } elseif ($password !== $konfirmasi) {
        $error = "Password dan konfirmasi tidak cocok.";
    } elseif (strlen($password) < 8 || !preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $error = "Password minimal 8 karakter, mengandung huruf kapital dan angka.";
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $conn->query("INSERT INTO user (username, password) VALUES ('$username', '$hash')");
        $sukses = "Registrasi berhasil. Silakan login.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Digital Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #4361ee;
        --primary-hover: #3a56d4;
        --primary-light: rgba(67, 97, 238, 0.1);
        --secondary: #f8fafc;
        --success: #06d6a0;
        --success-light: rgba(6, 214, 160, 0.1);
        --error: #ef476f;
        --error-light: rgba(239, 71, 111, 0.1);
        --text: #1a1a2e;
        --text-light: #6c757d;
        --border: rgba(0, 0, 0, 0.08);
        --glass: rgba(255, 255, 255, 0.9);
        --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
        --shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1);
        --shadow-lg: 0 10px 25px rgba(0, 0, 0, 0.1), 0 5px 10px rgba(0, 0, 0, 0.05);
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
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 1rem;
        background-attachment: fixed;
    }

    .container {
        max-width: 28rem;
        width: 100%;
        margin: 0 auto;
        animation: fadeIn 0.5s ease-out forwards;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(1rem); }
        to { opacity: 1; transform: translateY(0); }
    }

    .card {
        background: var(--glass);
        border-radius: var(--radius-lg);
        box-shadow: var(--shadow-lg);
        overflow: hidden;
        transition: var(--transition);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.18);
    }

    .card:hover {
        box-shadow: var(--shadow-lg), 0 8px 30px rgba(0, 0, 0, 0.12);
    }

    .card-header {
        background: linear-gradient(135deg, var(--primary), #4895ef);
        color: white;
        padding: 2rem 1.5rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .card-header::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        transform: rotate(30deg);
    }

    .card-header h1 {
        font-weight: 700;
        font-size: 1.75rem;
        letter-spacing: -0.5px;
        position: relative;
    }

    .card-body {
        padding: 2rem;
    }

    h2 {
        text-align: center;
        margin-bottom: 1.75rem;
        font-weight: 600;
        font-size: 1.5rem;
        color: var(--text);
        position: relative;
    }

    h2::after {
        content: '';
        display: block;
        width: 3rem;
        height: 4px;
        background: var(--primary);
        margin: 0.75rem auto 0;
        border-radius: 2px;
    }

    .form-group {
        margin-bottom: 1.5rem;
        position: relative;
    }

    .form-label {
        display: block;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
        font-weight: 500;
        color: var(--text);
        transition: var(--transition);
    }

    .input-icon {
        position: absolute;
        left: 1rem;
        top: 2.75rem;
        color: var(--text-light);
        transition: var(--transition);
        z-index: 2;
    }

    .form-control {
        width: 100%;
        padding: 0.875rem 1rem 0.875rem 2.75rem;
        border: 1px solid var(--border);
        border-radius: var(--radius-sm);
        font-size: 0.9375rem;
        transition: var(--transition);
        background-color: rgba(255, 255, 255, 0.7);
        box-shadow: var(--shadow-inset);
        position: relative;
        z-index: 1;
    }

    .form-control::placeholder {
        color: var(--text-light);
        opacity: 0.6;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px var(--primary-light), var(--shadow-inset);
        background-color: white;
    }

    .password-toggle {
        position: absolute;
        right: 1rem;
        top: 2.75rem;
        cursor: pointer;
        color: var(--text-light);
        transition: var(--transition);
        z-index: 2;
        background: rgba(255, 255, 255, 0.7);
        padding: 0.25rem;
        border-radius: 50%;
        width: 1.5rem;
        height: 1.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .password-toggle:hover {
        color: var(--primary);
        background: rgba(255, 255, 255, 0.9);
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        padding: 1rem 1.5rem;
        background: linear-gradient(to right, var(--primary), #4895ef);
        color: white;
        font-weight: 600;
        border: none;
        border-radius: var(--radius-sm);
        cursor: pointer;
        transition: var(--transition);
        margin-top: 0.5rem;
        box-shadow: 0 4px 6px rgba(67, 97, 238, 0.2);
        position: relative;
        overflow: hidden;
        z-index: 1;
    }

    .btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(to right, var(--primary-hover), #3f78e0);
        opacity: 0;
        transition: var(--transition);
        z-index: -1;
    }

    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(67, 97, 238, 0.25);
    }

    .btn:hover::before {
        opacity: 1;
    }

    .btn:active {
        transform: translateY(0);
        box-shadow: 0 4px 6px rgba(67, 97, 238, 0.2);
    }

    .btn i {
        margin-right: 0.75rem;
        transition: var(--transition);
    }

    .btn:hover i {
        transform: translateX(3px);
    }

    .alert {
        padding: 0.875rem 1rem;
        border-radius: var(--radius-sm);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        font-size: 0.875rem;
        background-color: white;
        box-shadow: var(--shadow-sm);
        border-left: 4px solid transparent;
    }

    .alert-error {
        background-color: var(--error-light);
        color: var(--error);
        border-left-color: var(--error);
    }

    .alert-success {
        background-color: var(--success-light);
        color: var(--success);
        border-left-color: var(--success);
    }

    .alert i {
        margin-right: 0.75rem;
        font-size: 1.1rem;
    }

    .text-center {
        text-align: center;
    }

    .text-muted {
        color: var(--text-light);
        font-size: 0.875rem;
        margin-top: 1.5rem;
    }

    .link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        position: relative;
    }

    .link:hover {
        color: var(--primary-hover);
    }

    .link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: var(--primary);
        transition: var(--transition);
    }

    .link:hover::after {
        width: 100%;
    }

    .password-strength {
        margin-top: 0.5rem;
        font-size: 0.75rem;
        display: flex;
        align-items: center;
        color: var(--text-light);
    }

    .password-strength i {
        margin-right: 0.5rem;
    }

    @media (max-width: 640px) {
        .card-header {
            padding: 1.75rem 1.25rem;
        }
        
        .card-body {
            padding: 1.75rem 1.5rem;
        }
        
        h2 {
            font-size: 1.375rem;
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
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h1>Digital Library</h1>
            </div>
            <div class="card-body">
                <h2 class="text-center" style="margin-bottom: 1.5rem; font-weight: 600;">Daftar Akun</h2>
                
                <form method="POST">
                    <div class="form-group">
                        <label for="username" class="form-label">Username</label>
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="username" name="username" class="form-control" placeholder="Masukkan username" required>
                    </div>

                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password" required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword('password')"></i>
                    </div>

                    <div class="form-group">
                        <label for="konfirmasi" class="form-label">Konfirmasi Password</label>
                        <i class="fas fa-lock input-icon"></i>
                        <input type="password" id="konfirmasi" name="konfirmasi" class="form-control" placeholder="Konfirmasi password" required>
                        <i class="fas fa-eye password-toggle" onclick="togglePassword('konfirmasi')"></i>
                    </div>

                    <?php if(!empty($error)): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?php echo htmlspecialchars($error); ?></span>
                    </div>
                    <?php endif; ?>

                    <?php if(!empty($sukses)): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span><?php echo htmlspecialchars($sukses); ?></span>
                    </div>
                    <?php endif; ?>

                    <button type="submit" name="register" class="btn">
                        <i class="fas fa-user-plus"></i> Daftar
                    </button>

                    <p class="text-center text-muted" style="margin-top: 1.5rem;">
                        Sudah punya akun? <a href="login.php" class="link">Login disini</a>
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(id) {
            const input = document.getElementById(id);
            const icon = input.nextElementSibling;
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body>
</html>