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

$target_user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user_data = null;
$profile = null;
$rekomendasi = [];

if ($target_user_id) {
    // Fetch Student Info
    $user_res = mysqli_query($conn, "SELECT nama, role FROM users WHERE id = $target_user_id");
    $user_data = mysqli_fetch_assoc($user_res);

    if (!$user_data || $user_data['role'] !== 'mahasiswa') {
        header("Location: mahasiswa_rekomendasi.php?msg=Invalid Student"); // Kembali ke list
        exit;
    }

    // Fetch Profile
    $profile_res = mysqli_query($conn, "SELECT minat, target_karir FROM mahasiswa_profile WHERE user_id = $target_user_id");
    $profile = mysqli_fetch_assoc($profile_res);

    // Fetch Recommendations
    $query = "
      SELECT r.*, s.nama_skill, s.domain 
      FROM rekomendasi r
      JOIN skills s ON r.skill_id = s.id
      WHERE r.user_id = $target_user_id
      ORDER BY r.skor_rekomendasi DESC
    ";
    $rekomendasi_res = mysqli_query($conn, $query);
    while ($row = mysqli_fetch_assoc($rekomendasi_res)) {
        $score = $row['skor_rekomendasi'];
        $priority = ($score >= 80) ? 'Tinggi' : (($score >= 60) ? 'Menengah' : 'Pendukung');
        
        $rekomendasi[] = [
            'skill' => $row['nama_skill'],
            'domain' => $row['domain'],
            'skor' => (int)$score,
            'prioritas' => $priority,
            'alasan' => $row['alasan']
        ];
    }
} else {
    // Fetch All Students with their profiles and recommendation counts
    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
    $sql_students = "
        SELECT u.id, u.nama, u.email, p.target_karir, p.minat,
        (SELECT COUNT(*) FROM rekomendasi WHERE user_id = u.id) as total_rekomendasi
        FROM users u
        LEFT JOIN mahasiswa_profile p ON u.id = p.user_id
        WHERE u.role = 'mahasiswa'
    ";
    if ($search) {
        $sql_students .= " AND (u.nama LIKE '%$search%' OR u.email LIKE '%$search%')";
    }
    $sql_students .= " ORDER BY u.nama ASC";
    $students_res = mysqli_query($conn, $sql_students);
    $students = mysqli_fetch_all($students_res, MYSQLI_ASSOC);
}

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php';
?>
<link rel="stylesheet" href="<?php echo $BASE_PATH; ?>/assets/<?php echo $THEME; ?>/css/admin-dashboard.css?v=<?php echo time(); ?>">

<main class="main-content">
  <div class="content-wrapper">
    
    <?php if ($target_user_id): ?>
        <!-- DETAILED REPORT VIEW -->
        <div class="page-header">
          <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 24px;">
            <a href="mahasiswa_rekomendasi.php" class="theme-toggle-btn" style="text-decoration: none;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </a>
            <h1>Rekomendasi: <?php echo htmlspecialchars($user_data['nama']); ?></h1>
          </div>
          <p>Melihat detail analisis skill dan rekomendasi jalur pengembangan mahasiswa.</p>
        </div>

        <div class="stats-grid-enhanced" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
          <div class="stat-card glass-card">
            <div class="stat-label">BIDANG MINAT</div>
            <div class="stat-number"><?php echo $profile['minat'] ?? 'Belum Diatur'; ?></div>
          </div>
          <div class="stat-card glass-card">
            <div class="stat-label">TARGET KARIR</div>
            <div class="stat-number" style="font-size: 18px;"><?php echo $profile['target_karir'] ?? 'Belum Diatur'; ?></div>
          </div>
          <div class="stat-card glass-card">
            <div class="stat-label">TOTAL SKILL</div>
            <div class="stat-number"><?php echo count($rekomendasi); ?></div>
          </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 24px;">
          <?php if (count($rekomendasi) > 0): ?>
            <?php foreach ($rekomendasi as $r): ?>
                <div class="glass-card" style="padding: 24px;">
                  <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
                    <div>
                      <h4 style="font-size: 20px; font-weight: 700; margin-bottom: 4px;"><?php echo $r['skill']; ?></h4>
                      <p style="color: var(--text-muted); font-size: 13px;">Domain: <?php echo $r['domain']; ?></p>
                    </div>
                    <span class="badge" style="background: <?php 
                      echo ($r['prioritas'] === 'Tinggi' ? 'rgba(16, 185, 129, 0.1)' : 
                           ($r['prioritas'] === 'Menengah' ? 'rgba(245, 158, 11, 0.1)' : 'rgba(99, 102, 241, 0.1)')); ?>; 
                      color: <?php 
                      echo ($r['prioritas'] === 'Tinggi' ? 'var(--success)' : 
                           ($r['prioritas'] === 'Menengah' ? 'var(--warning)' : 'var(--primary-light)')); ?>;">
                      <?php echo strtoupper($r['prioritas']); ?>
                    </span>
                  </div>
                  <div style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--primary-light); padding: 16px; border-radius: 0 12px 12px 0;">
                    <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; margin: 0;"><?php echo $r['alasan']; ?></p>
                  </div>
                </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="glass-card" style="text-align: center; padding: 60px;">
               <div style="font-size: 48px; margin-bottom: 20px;">🔍</div>
               <h3>Belum Ada Data</h3>
               <p style="color: var(--text-muted);">Mahasiswa ini belum menyelesaikan assessment bimbingan karir.</p>
            </div>
          <?php endif; ?>
        </div>

    <?php else: ?>
        <!-- STUDENT LIST VIEW -->
        <div class="page-header">
          <h1>Pusat Rekomendasi Mahasiswa</h1>
          <p>Daftar seluruh mahasiswa dan status analisis rekomendasi skill mereka.</p>
        </div>

        <!-- Search Bar -->
        <div class="glass-card mb-5" style="padding: 32px;">
            <form method="GET" style="display: flex; gap: 12px;">
                <input type="text" name="search" placeholder="Cari mahasiswa berdasarkan nama atau email..." 
                       value="<?php echo htmlspecialchars($search ?? ''); ?>"
                       class="form-control" style="height: 54px; border-radius: 12px; background: rgba(15, 23, 42, 0.4);">
                <button type="submit" class="btn btn-primary" style="padding: 0 32px; border-radius: 12px;">Cari</button>
            </form>
        </div>

        <div class="user-cards-grid">
          <?php if (count($students) > 0): ?>
            <?php foreach ($students as $s): ?>
                <div class="user-card-premium">
                  <div class="card-top-section">
                    <div class="user-main-meta">
                        <span class="user-name-bold"><?php echo htmlspecialchars($s['nama'] ?: 'No Name'); ?></span>
                        <span class="user-email-muted"><?php echo htmlspecialchars($s['email']); ?></span>
                    </div>
                    <?php if ($s['total_rekomendasi'] > 0): ?>
                        <span class="badge-glow" style="background: rgba(16, 185, 129, 0.1); color: var(--success);">READY</span>
                    <?php else: ?>
                        <span class="badge-glow" style="background: rgba(239, 68, 68, 0.1); color: var(--danger);">NO DATA</span>
                    <?php endif; ?>
                  </div>
                  <div class="card-mid-section">
                    <div class="data-item">
                        <span class="data-label">Target Karir</span>
                        <span class="data-value" style="font-size: 13px;"><?php echo $s['target_karir'] ?: 'Belum Assessment'; ?></span>
                    </div>
                    <div class="data-item" style="text-align: right;">
                        <span class="data-label">Total Skill</span>
                        <span class="data-value"><?php echo $s['total_rekomendasi']; ?> Skills</span>
                    </div>
                  </div>
                  <div class="card-bottom-actions">
                    <a href="mahasiswa_rekomendasi.php?id=<?php echo $s['id']; ?>" class="btn-card-action w-100" style="background: rgba(99, 102, 241, 0.1); color: var(--primary) !important;">
                      Lihat Analisis Lengkap →
                    </a>
                  </div>
                </div>
            <?php endforeach; ?>
          <?php else: ?>
            <div class="glass-card w-100" style="padding: 60px; text-align: center; grid-column: 1 / -1;">
                <p style="color: var(--text-muted);">Tidak ada data mahasiswa ditemukan.</p>
            </div>
          <?php endif; ?>
        </div>
    <?php endif; ?>

  </div>
</main>

<?php include '../views/'.$THEME.'/footer.php'; ?>
