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

// Handle User Actions (Delete)
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    // Prevent self-deletion
    if ($id != $_SESSION['user_id']) {
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        header("Location: users.php?msg=User deleted successfully");
        exit;
    }
}

// Fetch Users
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$sql = "SELECT id, nama, email, role, created_at FROM users";
if ($search) {
    $sql .= " WHERE nama LIKE '%$search%' OR email LIKE '%$search%'";
}
$sql .= " ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
$users = mysqli_fetch_all($result, MYSQLI_ASSOC);

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php'; 
?>
<link rel="stylesheet" href="<?php echo $BASE_PATH; ?>/assets/<?php echo $THEME; ?>/css/admin-dashboard.css?v=<?php echo time(); ?>">

<main class="main-content">
  <div class="content-wrapper">
    <div class="page-header" style="display: flex; justify-content: space-between; align-items: center;">
      <div>
        <h1>Manage Users</h1>
        <p>Overview of all registered users in the system.</p>
      </div>
      <a href="users_add.php" class="ai-insights-btn" style="text-decoration: none;">Add New User +</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
      <div class="glass-card" style="padding: 15px; margin-bottom: 20px; border-left: 4px solid var(--success); color: var(--success);">
        <?php echo htmlspecialchars($_GET['msg']); ?>
      </div>
    <?php endif; ?>

    <!-- Modern Search & Action Bar -->
    <div class="glass-card mb-5" style="border: 1px solid rgba(255,255,255,0.05); padding: 32px; border-radius: 24px; box-shadow: var(--shadow-premium);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
          <h2 style="font-size: 24px; font-weight: 800; color: #fff; margin: 0;">Daftar Pengguna</h2>
          <p style="color: var(--text-muted); font-size: 14px; margin: 4px 0 0 0;">Kelola akses dan bimbingan mahasiswa secara real-time.</p>
        </div>
        <a href="users_add.php" class="ai-insights-btn" style="text-decoration: none; display: flex; align-items: center; gap: 8px; border-radius: 12px; padding: 12px 24px;">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          Tambah User
        </a>
      </div>

      <form method="GET" style="display: flex; gap: 12px;">
        <div style="position: relative; flex: 1;">
          <input type="text" name="search" placeholder="Cari berdasarkan nama lengkap atau alamat email..." 
                 value="<?php echo htmlspecialchars($search); ?>"
                 class="form-control" style="height: 60px; padding-left: 56px; border-radius: 16px; background: rgba(15, 23, 42, 0.4); border-color: rgba(255,255,255,0.1);">
          <div style="position: absolute; left: 22px; top: 50%; transform: translateY(-50%); color: var(--primary); opacity: 0.8;">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          </div>
        </div>
        <button type="submit" class="btn btn-primary" style="height: 60px; padding: 0 40px; border-radius: 16px; font-weight: 700; font-size: 15px;">Terapkan Filter</button>
        <?php if ($search): ?>
          <a href="users.php" class="btn btn-outline" style="height: 60px; padding: 0 24px; border-radius: 16px; display: flex; align-items: center; border-color: rgba(239, 68, 68, 0.3); color: var(--danger) !important;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
          </a>
        <?php endif; ?>
      </form>
    </div>

    <!-- SaaS-Style Card Grid -->
    <div class="user-cards-grid">
      <?php foreach ($users as $user): ?>
        <?php 
          // Generate Initials
          $name_parts = explode(' ', $user['nama'] ?: 'U');
          $initials = strtoupper(($name_parts[0][0] ?? '') . ($name_parts[1][0] ?? ''));
        ?>
        <div class="user-card-premium">
          <div class="card-top-section">
            <div class="user-avatar-initials">
              <?php echo $initials ?: 'U'; ?>
            </div>
            <div class="user-main-meta">
              <span class="user-name-bold"><?php echo htmlspecialchars($user['nama'] ?: 'User'); ?></span>
              <span class="user-email-muted"><?php echo htmlspecialchars($user['email']); ?></span>
            </div>
            <div class="card-actions-float">
               <span class="badge-glow" style="background: <?php 
                  echo ($user['role'] === 'admin' ? 'rgba(99, 102, 241, 0.1)' : 'rgba(6, 182, 212, 0.1)'); ?>; 
                  color: <?php echo ($user['role'] === 'admin' ? 'var(--primary)' : 'var(--accent)'); ?>;">
                  <?php echo strtoupper($user['role']); ?>
                </span>
            </div>
          </div>

          <div class="card-mid-section">
            <div class="data-item">
              <span class="data-label">Joined Since</span>
              <span class="data-value"><?php echo date('d M Y', strtotime($user['created_at'])); ?></span>
            </div>
            <div class="data-item" style="text-align: right;">
              <span class="data-label">Akses Level</span>
              <span class="data-value" style="color: <?php echo ($user['role'] === 'admin' ? 'var(--primary)' : 'var(--accent)'); ?>;">
                <?php echo $user['role'] === 'admin' ? 'Superuser' : 'Standard'; ?>
              </span>
            </div>
          </div>

          <div class="card-bottom-actions">
            <?php if ($user['role'] === 'mahasiswa'): ?>
              <a href="mahasiswa_rekomendasi.php?id=<?php echo $user['id']; ?>" class="btn-card-action" style="background: rgba(99, 102, 241, 0.1); color: var(--primary) !important; border-color: rgba(99, 102, 241, 0.2);">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
                Rekomendasi
              </a>
            <?php endif; ?>

            <a href="users_edit.php?id=<?php echo $user['id']; ?>" class="btn-card-action" style="background: rgba(255, 255, 255, 0.03); color: var(--text-primary) !important;">
              <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/><path d="m15 5 4 4"/></svg>
              Edit
            </a>

            <?php if ($user['id'] != $_SESSION['user_id']): ?>
              <a href="users.php?delete=<?php echo $user['id']; ?>" 
                 onclick="return confirm('Hapus pengguna ini secara permanen?')"
                 class="btn-card-action" style="background: rgba(239, 68, 68, 0.05); color: var(--danger) !important; border-color: rgba(239, 68, 68, 0.15);">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/></svg>
              </a>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</main>
<?php include '../views/'.$THEME.'/footer.php'; ?>
