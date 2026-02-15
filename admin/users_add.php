<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); 
ini_set('session.use_strict_mode', 1);
session_start();

require_once '../lib/auth.php';
require_once '../lib/functions.php';

requireAuth();
if (getUserRole() !== 'admin') {
    redirect('../login.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $role = sanitize($_POST['role']);

    if (empty($nama) || empty($email) || empty($password)) {
        $error = "All fields are required.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "ssss", $nama, $email, $hashed, $role);
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: users.php?msg=User added successfully");
            exit;
        } else {
            $error = "Email already exists or database error.";
        }
        mysqli_stmt_close($stmt);
    }
}

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php';
?>

<main class="main-content">
  <div class="content-wrapper">
    <div class="page-header">
      <h1>Add New User</h1>
      <p>Create a new account for staff or students.</p>
    </div>

    <div class="glass-card" style="max-width: 700px; margin: 0 auto; padding: 48px; border-radius: 32px; border: 1px solid rgba(255,255,255,0.05); box-shadow: var(--shadow-premium);">
      <div style="text-align: center; margin-bottom: 40px;">
        <div style="width: 80px; height: 80px; background: rgba(99, 102, 241, 0.1); border-radius: 24px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary);"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
        </div>
        <h2 style="font-size: 28px; font-weight: 800; color: #fff; letter-spacing: -0.03em; margin: 0;">Tambah Pengguna Baru</h2>
        <p style="color: var(--text-muted); margin-top: 8px;">Daftarkan akun staf atau mahasiswa ke dalam sistem.</p>
      </div>

      <?php if ($error): ?>
        <div class="glass-card" style="padding: 15px; margin-bottom: 30px; border-left: 4px solid var(--danger); color: var(--danger); background: rgba(239, 68, 68, 0.05);">
          <strong>Error:</strong> <?php echo $error; ?>
        </div>
      <?php endif; ?>

      <form method="POST" style="display: flex; flex-direction: column; gap: 24px;">
        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">👤</span> Nama Lengkap
          </label>
          <input type="text" name="nama" class="form-control" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); font-size: 15px;" required placeholder="E.g. John Doe">
        </div>

        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">📧</span> Alamat Email
          </label>
          <input type="email" name="email" class="form-control" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); font-size: 15px;" required placeholder="name@umc.ac.id">
        </div>

        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">🛡️</span> Peran / Role
          </label>
          <select name="role" class="form-select" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); background-position: right 20px center; font-size: 15px; font-weight: 600;">
            <option value="mahasiswa">Mahasiswa</option>
            <option value="admin">Administrator</option>
            <option value="dosen">Dosen</option>
            <option value="kaprodi">Kaprodi</option>
            <option value="dekan">Dekan</option>
          </select>
        </div>

        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">🔑</span> Kata Sandi
          </label>
          <input type="password" name="password" class="form-control" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); font-size: 15px;" required placeholder="••••••••">
          <small style="color: var(--text-muted); margin-top: 10px; display: block; font-weight: 500;">Saran: Gunakan kombinasi angka dan simbol agar lebih aman.</small>
        </div>

        <div style="display: flex; gap: 16px; margin-top: 16px;">
          <a href="users.php" class="btn btn-outline" style="flex: 1; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; border-color: rgba(255,255,255,0.1); font-weight: 700;">Batal</a>
          <button type="submit" class="ai-insights-btn" style="flex: 2; height: 60px; border-radius: 16px; font-size: 16px; font-weight: 800;">
            Daftarkan User Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php include '../views/'.$THEME.'/footer.php'; ?>
