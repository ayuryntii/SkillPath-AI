<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/auth.php';
require_once '../lib/functions.php';
requireAuth();

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php';
?>

<main class="main-content">
  <div class="content-wrapper">
    
    <div class="page-header">
      <h1>Profil Mahasiswa</h1>
      <p>Kelola informasi pribadi dan akademik Anda.</p>
    </div>

    <div class="dashboard-grid">
      <!-- Personal Information -->
      <div class="glass-card">
        <h2 class="card-title" style="margin-bottom: 24px;">Informasi Pribadi</h2>
        <form>
          <div class="form-input-group">
            <label>Nama Lengkap</label>
            <input type="text" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" class="form-control">
          </div>
          <div class="form-input-group">
            <label>Email</label>
            <input type="email" value="<?php echo htmlspecialchars($_SESSION['email'] ?? ''); ?>" class="form-control">
          </div>
          <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-input-group">
              <label>NIM</label>
              <input type="text" value="2024001" class="form-control">
            </div>
            <div class="form-input-group">
              <label>Program Studi</label>
              <input type="text" value="Teknik Informatika" class="form-control">
            </div>
          </div>
          <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 16px;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
            Simpan Perubahan
          </button>
        </form>
      </div>

      <!-- Academic Information -->
      <div style="display: flex; flex-direction: column; gap: 24px;">
        <div class="glass-card">
          <h2 class="card-title" style="margin-bottom: 24px;">Status Akademik</h2>
          <div style="display: flex; flex-direction: column; gap: 24px;">
            <div>
              <div class="stat-label">IPK Terakhir</div>
              <div class="stat-number">3.75</div>
              <span style="color: var(--success); font-size: 12px; font-weight: 700;">Cumlaude Position</span>
            </div>
            <div>
              <div class="stat-label">SKS Diselesaikan</div>
              <div class="stat-number">108 / 144</div>
              <div class="stat-progress">
                <div class="progress-bar-mini" style="width: 75%;"></div>
              </div>
            </div>
            <div style="display: flex; justify-content: space-between; align-items: center;">
              <div>
                <div class="stat-label">Status</div>
                <span class="badge badge-success">AKTIF</span>
              </div>
              <div>
                <div class="stat-label">Angkatan</div>
                <span style="font-weight: 700;">2022</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Change Password -->
    <div class="glass-card" style="margin-top: 24px;">
      <h2 class="card-title" style="margin-bottom: 24px;">🛡️ Keamanan Akun</h2>
      <form>
        <div class="stats-grid-enhanced" style="grid-template-columns: repeat(3, 1fr); gap: 20px;">
          <div class="form-input-group">
            <label>Password Lama</label>
            <input type="password" placeholder="••••••••" class="form-control">
          </div>
          <div class="form-input-group">
            <label>Password Baru</label>
            <input type="password" placeholder="••••••••" class="form-control">
          </div>
          <div class="form-input-group">
            <label>Konfirmasi Password</label>
            <input type="password" placeholder="••••••••" class="form-control">
          </div>
        </div>
        <button type="submit" class="btn btn-outline" style="margin-top: 16px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          Update Keamanan Akun
        </button>
      </form>
    </div>
  </div>
</main>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
