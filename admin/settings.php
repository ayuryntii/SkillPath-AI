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

// Handle Update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST['settings'] as $key => $value) {
        $key = sanitize($key);
        $value = sanitize($value);
        $stmt = mysqli_prepare($conn, "UPDATE settings SET setting_value = ? WHERE setting_key = ?");
        mysqli_stmt_bind_param($stmt, "ss", $value, $key);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
    header("Location: settings.php?msg=Settings updated successfully");
    exit;
}

// Fetch Settings
$result = mysqli_query($conn, "SELECT * FROM settings");
$settings = [];
while ($row = mysqli_fetch_assoc($result)) {
    $settings[$row['setting_key']] = $row['setting_value'];
}

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php';
?>

<main class="main-content">
  <div class="content-wrapper">
    <div class="page-header">
      <h1>Site Settings</h1>
      <p>Configure global application parameters.</p>
    </div>

    <?php if (isset($_GET['msg'])): ?>
      <div class="glass-card" style="padding: 15px; margin-bottom: 20px; border-left: 4px solid var(--success); color: var(--success);">
        <?php echo htmlspecialchars($_GET['msg']); ?>
      </div>
    <?php endif; ?>

    <div class="glass-card" style="max-width: 800px; margin: 0 auto; padding: 48px; border-radius: 32px; border: 1px solid rgba(255,255,255,0.05); box-shadow: var(--shadow-premium);">
      <div style="text-align: center; margin-bottom: 40px;">
        <div style="width: 80px; height: 80px; background: rgba(99, 102, 241, 0.1); border-radius: 24px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 20px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary);"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        </div>
        <h2 style="font-size: 28px; font-weight: 800; color: #fff; letter-spacing: -0.03em; margin: 0;">Pengaturan Sistem</h2>
        <p style="color: var(--text-muted); margin-top: 8px;">Kelola preferensi global aplikasi di satu tempat.</p>
      </div>

      <form method="POST" style="display: flex; flex-direction: column; gap: 24px;">
        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">🏢</span> Nama Aplikasi (Site Name)
          </label>
          <input type="text" name="settings[site_name]" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" 
                 class="form-control" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); font-size: 15px;" placeholder="SkillPath AI">
          <small style="color: var(--text-muted); margin-top: 10px; display: block; font-weight: 500;">Judul utama yang akan tampil di seluruh aplikasi.</small>
        </div>

        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">📝</span> Teks Footer
          </label>
          <input type="text" name="settings[footer_text]" value="<?php echo htmlspecialchars($settings['footer_text'] ?? ''); ?>" 
                 class="form-control" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); font-size: 15px;" placeholder="Copyright © 2026 Admin Team">
        </div>

        <div class="form-input-group">
          <label style="display: flex; align-items: center; gap: 8px; margin-bottom: 10px; color: #fff; font-weight: 700;">
            <span style="opacity: 0.5;">⚠️</span> Mode Pemeliharaan (Maintenance)
          </label>
          <select name="settings[maintenance_mode]" class="form-select" style="height: 60px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1); background-position: right 20px center; font-size: 15px; font-weight: 600;">
            <option value="off" <?php echo ($settings['maintenance_mode'] ?? '') === 'off' ? 'selected' : ''; ?>>Nonaktif (Normal 🟢)</option>
            <option value="on" <?php echo ($settings['maintenance_mode'] ?? '') === 'on' ? 'selected' : ''; ?>>Aktif (Pemeliharaan 🛠️)</option>
          </select>
          <small style="color: var(--warning); margin-top: 10px; display: block; font-weight: 600; opacity: 0.8;">Aktifkan untuk mengunci akses bagi pengguna non-admin.</small>
        </div>

        <div style="margin-top: 16px;">
          <button type="submit" class="ai-insights-btn" style="width: 100%; height: 60px; border-radius: 16px; font-size: 16px; font-weight: 800;">
            Simpan Konfigurasi Sekarang
          </button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php include '../views/'.$THEME.'/footer.php'; ?>
