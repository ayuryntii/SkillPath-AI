<?php
// Secure session settings
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // 1 in production with HTTPS
ini_set('session.cookie_path', '/');
ini_set('session.use_strict_mode', 1);
session_start();
if (isset($_SESSION['user_id']) && empty($_SESSION['role'])) {
// Incomplete session â€ clear it
session_destroy();
// Or just unset invalid parts: unset($_SESSION['user_id'], $_SESSION['role']);
}
// Include functions FIRST (so auth.php can use sanitize(), etc.)
require_once 'lib/functions.php';
require_once 'lib/auth.php';
// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
redirectBasedOnRole($_SESSION['role']);
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// CSRF Check
if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
die('Invalid request. CSRF token mismatch.');
}
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
if (empty($email) || empty($password)) {
$error = "Both fields are required.";
} else {
$role = login($email, $password);
if ($role) {
redirectBasedOnRole($role);
} else {
$error = "Invalid email or password.";
}
}
}
$csrfToken = generateCSRFToken();
?>
<!-- HTML -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SkillPath AI</title>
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
            padding: 24px;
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
            animation: float 20s infinite alternate ease-in-out;
        }
        .blob-1 { background: #3b82f6; top: -10%; left: -10%; }
        .blob-2 { background: #1d4ed8; bottom: -10%; right: -10%; animation-delay: -5s; }
        .blob-3 { background: #8b5cf6; top: 40%; right: 20%; animation-delay: -10s; }

        @keyframes float {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(50px, 30px) scale(1.1); }
        }

        .login-card {
            background: var(--glass-bg);
            backdrop-filter: blur(40px);
            -webkit-backdrop-filter: blur(40px);
            border: 1px solid var(--glass-border);
            border-radius: 32px;
            padding: 48px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
        }

        .login-card:hover {
            border-color: rgba(59, 130, 246, 0.4);
            transform: translateY(-5px);
            box-shadow: 0 40px 80px -20px rgba(0, 0, 0, 0.6);
        }

        .brand-logo {
            font-family: 'Outfit', sans-serif;
            font-size: 36px;
            font-weight: 800;
            letter-spacing: -0.04em;
            background: linear-gradient(135deg, #fff 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            text-align: center;
            margin-bottom: 8px;
        }

        .login-subtitle {
            text-align: center;
            color: var(--text-dim);
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 40px;
        }

        .form-label {
            font-size: 12px;
            font-weight: 800;
            color: var(--text-main);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            opacity: 0.8;
        }

        .form-control {
            background: rgba(15, 23, 42, 0.4);
            border: 1px solid var(--glass-border);
            padding: 14px 18px;
            border-radius: 14px;
            font-size: 16px;
            color: white;
            transition: all 0.3s ease;
        }

        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.2);
        }

        .form-control:focus {
            background: rgba(30, 41, 59, 0.6);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
            outline: none;
            color: white;
        }

        .btn-primary {
            background: var(--primary);
            border: none;
            padding: 16px;
            border-radius: 14px;
            font-weight: 700;
            width: 100%;
            margin-top: 16px;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 10px 20px -5px var(--primary-glow);
        }

        .btn-primary:hover {
            background: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -5px var(--primary-glow);
        }

        .register-link {
            text-align: center;
            margin-top: 32px;
            font-size: 14px;
            color: var(--text-dim);
        }

        .register-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .alert {
            border-radius: 16px;
            font-size: 14px;
            font-weight: 600;
            padding: 14px 20px;
            margin-bottom: 32px;
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            backdrop-filter: blur(10px);
        }
    </style>
</head>
<body>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="login-card">
        <div class="brand-logo">Skill Rec</div>
        <div class="login-subtitle">Silakan masuk ke akun Anda</div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 px-3 mb-4 rounded-3" style="font-size: 14px; font-weight: 500;">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES) ?>">
            
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="nama@kampus.id" required autofocus>
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between">
                    <label class="form-label">Password</label>
                    <a href="#" class="text-muted" style="font-size: 13px; text-decoration: none;">Lupa password?</a>
                </div>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Masuk Sekarang</button>

            <div class="register-link">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
