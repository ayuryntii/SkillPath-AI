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

/* Fetch real data */
$user_id = $_SESSION['user_id'];

// Fetch Profile
$profile_res = mysqli_query($conn, "SELECT minat, target_karir FROM mahasiswa_profile WHERE user_id = $user_id");
$profile = mysqli_fetch_assoc($profile_res);

// Fetch Recommendations
$query = "
  SELECT r.*, s.nama_skill, s.domain 
  FROM rekomendasi r
  JOIN skills s ON r.skill_id = s.id
  WHERE r.user_id = $user_id
  ORDER BY r.skor_rekomendasi DESC
";
$rekomendasi_res = mysqli_query($conn, $query);
$rekomendasi = [];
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
?>

<main class="main-content">
  <div class="content-wrapper">
    
    <!-- Header Section -->
    <div class="page-header">
      <h1>Rekomendasi Skill Development</h1>
      <p>Berdasarkan profil akademik, minat, dan target karir Anda menggunakan pendekatan Hybrid AI.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid-enhanced" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 40px;">
      <div class="stat-card glass-card" style="padding: 24px; display: flex; flex-direction: column; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div class="stat-icon-wrapper" style="background: rgba(99, 102, 241, 0.1); color: #6366f1; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h.01"/><path d="M16 11V7a4 4 0 0 0-8 0v4"/><rect width="18" height="12" x="3" y="11" rx="2"/></svg>
          </div>
          <span class="stat-label" style="font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Bidang Minat</span>
        </div>
        <div class="stat-value-wrapper">
          <span class="stat-number" style="font-size: 24px; font-weight: 800; color: var(--text-primary);"><?php echo $profile['minat'] ?? 'Web'; ?></span>
        </div>
      </div>

      <div class="stat-card glass-card" style="padding: 24px; display: flex; flex-direction: column; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div class="stat-icon-wrapper" style="background: rgba(6, 182, 212, 0.1); color: #06b1d4; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
          </div>
          <span class="stat-label" style="font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Target Karir</span>
        </div>
        <div class="stat-value-wrapper">
          <span class="stat-number" style="font-size: 20px; font-weight: 800; color: var(--text-primary);"><?php echo $profile['target_karir'] ?? 'Web Developer'; ?></span>
        </div>
      </div>

      <div class="stat-card glass-card" style="padding: 24px; display: flex; flex-direction: column; gap: 12px;">
        <div style="display: flex; align-items: center; gap: 12px;">
          <div class="stat-icon-wrapper" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b; width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/></svg>
          </div>
          <span class="stat-label" style="font-size: 13px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em;">Total Rekomendasi</span>
        </div>
        <div class="stat-value-wrapper">
          <span class="stat-number" style="font-size: 28px; font-weight: 800; color: var(--primary-light);"><?php echo count($rekomendasi); ?></span>
        </div>
      </div>
    </div>

    <!-- Recommendations List -->
    <div style="display: flex; flex-direction: column; gap: 24px;">
      <?php foreach ($rekomendasi as $r): ?>
        <div class="glass-card" style="padding: 24px;">
          <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 20px;">
            <div>
              <h4 style="font-size: 20px; font-weight: 700; margin-bottom: 4px;"><?php echo $r['skill']; ?></h4>
              <p style="color: var(--text-muted); font-size: 14px;">Domain: <?php echo $r['domain']; ?></p>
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

          <div style="margin-bottom: 24px;">
            <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
              <span style="font-size: 13px; font-weight: 600; color: var(--text-secondary);">Match Score</span>
              <span style="font-size: 13px; font-weight: 700; color: var(--primary-light);"><?php echo $r['skor']; ?>%</span>
            </div>
            <div style="height: 8px; background: rgba(255,255,255,0.05); border-radius: 100px; overflow: hidden;">
              <div style="width: <?php echo $r['skor']; ?>%; height: 100%; background: linear-gradient(90deg, var(--primary), var(--accent)); border-radius: inherit;"></div>
            </div>
          </div>

          <div style="background: rgba(255,255,255,0.02); border-left: 3px solid var(--primary-light); padding: 16px; border-radius: 0 12px 12px 0;">
            <h6 style="font-size: 13px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px; display: flex; align-items: center; gap: 8px;">
              <span>🤖</span> AI Explanation
            </h6>
            <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6;">
              <?php echo $r['alasan']; ?>
            </p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  </div>
</main>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
