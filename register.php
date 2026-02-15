<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
ini_set('session.use_strict_mode', 1);
session_start();
require_once 'lib/auth.php';
require_once 'lib/functions.php';
$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// CSRF Check
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
die('Invalid request. CSRF token mismatch.');
}
$nama = $_POST['nama'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
// jika tidak ada pilihan role maka role akan diisi dengan role: mahasiswa
$role = $_POST['role'] ?? 'mahasiswa';
if (empty($nama) || empty($email) || empty($password)) {
$error = "All fields are required.";
} else {
// Validate password strength
$passwordErrors = validatePassword($password, false); // ganti menjadi: false agar bebas membuat password
if (!empty($passwordErrors)) {
$error = implode('', $passwordErrors);
} else {
if (registerUser($nama, $email, $password, $role)) {
$success = "Registration successful! You can now log in.";
} else {
$error = "email already exists or registration failed.";
}
}
}
}
$csrfToken = generateCSRFToken();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | SkillPath AI</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-glow: rgba(59, 130, 246, 0.5);
            --bg-dark: #020617;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
            --glass-bg: rgba(15, 23, 42, 0.6);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
            color: var(--text-main);
            overflow: hidden;
            position: relative;
        }

        /* Mesh Background Blobs */
        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.2;
            z-index: -1;
            animation: float 25s infinite alternate ease-in-out;
        }
        .blob-1 { background: #3b82f6; top: -10%; right: -10%; }
        .blob-2 { background: #1d4ed8; bottom: -10%; left: -10%; animation-delay: -7s; }
        .blob-3 { background: #8b5cf6; bottom: 40%; left: 20%; animation-delay: -12s; }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-50px, -30px) scale(1.1); }
        }

        .register-card {
            background: var(--glass-bg);
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 40px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .register-card:hover {
            border-color: rgba(59, 130, 246, 0.4);
            transform: translateY(-5px);
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.6);
        }

        .brand-logo {
            font-family: 'Outfit', sans-serif;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.04em;
            background: linear-gradient(135deg, #fff 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            margin-bottom: 8px;
        }

        .register-subtitle {
            text-align: center;
            color: var(--text-dim);
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 32px;
        }

        .form-label {
            font-size: 11px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            opacity: 0.8;
        }

        .form-control, .form-select {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--glass-border);
            padding: 12px 18px;
            border-radius: 14px;
            font-size: 15px;
            color: white;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .form-control:focus, .form-select:focus {
            background: rgba(30, 41, 59, 0.6);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
            outline: none;
            color: white;
        }

        .form-select option {
            background: #0f172a;
            color: white;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 15px;
            border-radius: 14px;
            font-weight: 700;
            width: 100%;
            margin-top: 12px;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 10px 20px -5px var(--primary-glow);
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px var(--primary-glow);
        }

        .login-link {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: var(--text-dim);
        }

        .login-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .form-text {
            font-size: 11px;
            color: var(--text-dim);
            margin-top: 8px;
            line-height: 1.4;
        }

        .alert {
            border-radius: 16px;
            font-size: 14px;
            font-weight: 600;
            padding: 14px 20px;
            margin-bottom: 24px;
            backdrop-filter: blur(10px);
        }

        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
        }

        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            border: 1px solid rgba(16, 185, 129, 0.2);
            color: #6ee7b7;
        }
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="register-card">
        <div class="brand-logo">SkillPath AI</div>
        <div class="register-subtitle">Buat akun belajar Anda hari ini</div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 px-3 mb-4 rounded-3" style="font-size: 14px; font-weight: 500;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success py-2 px-3 mb-4 rounded-3" style="font-size: 14px; font-weight: 500;">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES) ?>">
            
            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap Anda" required autofocus>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@kampus.id" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                <div class="form-text">Minimal 8 karakter dengan kombinasi angka & huruf.</div>
            </div>

            <div class="mb-4">
                <label class="form-label">Daftar Sebagai</label>
                <select name="role" class="form-select" required>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="dosen">Dosen</option>
                    <option value="kaprodi">Kaprodi (Ketua Program Studi)</option>
                    <option value="dekan">Dekan (Pimpinan Fakultas)</option>
                    <option value="admin">Administrator Sistem</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>

            <div class="login-link">
                Sudah punya akun? <a href="login.php">Masuk di sini</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
