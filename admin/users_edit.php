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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = mysqli_prepare($conn, "SELECT id, nama, email, role FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$user) {
    header("Location: users.php?msg=User not found");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = sanitize($_POST['nama']);
    $role = sanitize($_POST['role']);
    $password = $_POST['password'];

    if (empty($nama)) {
        $error = "Name is required.";
    } else {
        if (!empty($password)) {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, "UPDATE users SET nama = ?, role = ?, password = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "sssi", $nama, $role, $hashed, $id);
        } else {
            $stmt = mysqli_prepare($conn, "UPDATE users SET nama = ?, role = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "ssi", $nama, $role, $id);
        }
        
        if (mysqli_stmt_execute($stmt)) {
            header("Location: users.php?msg=User updated successfully");
            exit;
        } else {
            $error = "Database error.";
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
      <h1>Edit User</h1>
      <p>Modify account details for <strong><?php echo htmlspecialchars($user['email']); ?></strong>.</p>
    </div>

    <div class="glass-card" style="max-width: 700px; margin: 0 auto; padding: 48px; border-radius: 32px; border: 1px solid rgba(255,255,255,0.05); box-shadow: var(--shadow-premium);">
      <div style="text-align: center; margin-bottom: 40px;">
        <div style="width: 80px; height: 80px; background: rgba(6, 182, 212, 0.1); border-radius: 24px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--accent);"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
        </div>
        <h2 style="font-size: 28px; font-weight: 800; color: #fff; letter-spacing: -0.03em; margin: 0;">Edit Profil Pengguna</h2>
        <p style="color: var(--text-muted); margin-top: 8px;">Memperbarui informasi untuk <strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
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
          <input type="text" name="nama" value="<?php echo htmlspecialchars($user['nama']); ?>" 
                 class="form-control" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); font-size: 15px;" required>
        </div>

        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">📧</span> Alamat Email (Read-only)
          </label>
          <input type="email" value="<?php echo htmlspecialchars($user['email']); ?>" 
                 class="form-control" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.2); border-color: rgba(255,255,255,0.05); font-size: 15px; color: var(--text-muted);" disabled>
        </div>

        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">🛡️</span> Peran / Role
          </label>
          <select name="role" class="form-select" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); background-position: right 20px center; font-size: 15px; font-weight: 600;">
            <option value="mahasiswa" <?php echo $user['role'] === 'mahasiswa' ? 'selected' : ''; ?>>Mahasiswa</option>
            <option value="admin" <?php echo $user['role'] === 'admin' ? 'selected' : ''; ?>>Administrator</option>
            <option value="dosen" <?php echo $user['role'] === 'dosen' ? 'selected' : ''; ?>>Dosen</option>
            <option value="kaprodi" <?php echo $user['role'] === 'kaprodi' ? 'selected' : ''; ?>>Kaprodi</option>
            <option value="dekan" <?php echo $user['role'] === 'dekan' ? 'selected' : ''; ?>>Dekan</option>
          </select>
        </div>

        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">🔑</span> Ganti Kata Sandi
          </label>
          <input type="password" name="password" class="form-control" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); font-size: 15px;" placeholder="••••••••">
          <small style="color: var(--text-muted); margin-top: 10px; display: block; font-weight: 500;">Biarkan kosong jika tidak ingin mengubah password.</small>
        </div>

        <div style="display: flex; gap: 16px; margin-top: 16px;">
          <a href="users.php" class="btn btn-outline" style="flex: 1; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; border-color: rgba(255,255,255,0.1); font-weight: 700;">Batal</a>
          <button type="submit" class="ai-insights-btn" style="flex: 2; height: 60px; border-radius: 16px; font-size: 16px; font-weight: 800; background: linear-gradient(135deg, var(--accent), #0284c7);">
            Simpan Perubahan User
          </button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php include '../views/'.$THEME.'/footer.php'; ?>
