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

$user_id = $_SESSION['user_id'];

// 1. Fetch Profile Stats
$profile_res = mysqli_query($conn, "SELECT ipk, target_karir FROM mahasiswa_profile WHERE user_id = $user_id");
$profile = mysqli_fetch_assoc($profile_res);
$ipk = $profile['ipk'] ?? 0.0;
$karir = $profile['target_karir'] ?? "Belum Diatur";

// 2. Skill Count
$skill_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM assessment WHERE user_id = $user_id");
$skill_count_row = mysqli_fetch_assoc($skill_count_res);
$skill_count = $skill_count_row['total'] ?? 0;

// 3. Recommendation Count
$reko_count_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM rekomendasi WHERE user_id = $user_id");
$reko_count_row = mysqli_fetch_assoc($reko_count_res);
$rekomendasi_count = $reko_count_row['total'] ?? 0;

// 4. Chart Data
$chart_data_query = "
  SELECT s.domain, AVG(a.skor) as avg_skor
  FROM skills s
  LEFT JOIN assessment a ON s.id = a.skill_id AND a.user_id = $user_id
  GROUP BY s.domain
";
$chart_res = mysqli_query($conn, $chart_data_query);
$chart_labels = [];
$chart_values = [];
while ($row = mysqli_fetch_assoc($chart_res)) {
    $chart_labels[] = $row['domain'];
    $chart_values[] = (int)($row['avg_skor'] ?? 0);
}

// 5. Top 3 Recommendations
$top_reko_query = "
  SELECT r.*, s.nama_skill 
  FROM rekomendasi r 
  JOIN skills s ON r.skill_id = s.id 
  WHERE r.user_id = $user_id 
  ORDER BY r.skor_rekomendasi DESC 
  LIMIT 3
";
$top_reko_res = mysqli_query($conn, $top_reko_query);
$top_recommendations = [];
while ($row = mysqli_fetch_assoc($top_reko_res)) {
    $top_recommendations[] = $row;
}
?>

<main class="main-content">
  <div class="content-wrapper">
    
    <!-- Welcome Header -->
    <div class="page-header mb-5">
      <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 8px;">
        <span style="padding: 8px 16px; background: rgba(99, 102, 241, 0.1); color: var(--primary); border-radius: 100px; font-size: 12px; font-weight: 800; letter-spacing: 0.05em;">DASHBOARD AKADEMIK</span>
      </div>
      <h1 style="font-size: 42px; letter-spacing: -0.04em;">Halo, <span class="user-name" style="background: linear-gradient(135deg, var(--primary), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Selamat Datang!</span> ✨</h1>
      <p style="font-size: 18px; opacity: 0.8;">Inilah ringkasan kompetensi dan jalur karir masa depan Anda.</p>
    </div>

    <!-- Premium Stats Grid -->
    <div class="stats-grid-enhanced mb-5">
      <div class="stat-card-premium">
        <div class="icon-box">🎓</div>
        <div class="card-label">Indeks Prestasi</div>
        <div class="card-value-group">
          <div class="card-value"><?php echo number_format($ipk, 2); ?></div>
          <div class="card-trend trend-up" style="font-size: 9px;"><?php echo $ipk >= 3.5 ? 'EXCELLENT' : ($ipk >= 3.0 ? 'GREAT' : 'GOOD'); ?></div>
        </div>
        <div class="progress-container">
          <div class="progress-fill" style="width: <?php echo min(100, ($ipk/4)*100); ?>%"></div>
        </div>
      </div>

      <div class="stat-card-premium" style="border-top: 4px solid var(--accent);">
        <div class="icon-box" style="color: var(--accent);">🚀</div>
        <div class="card-label">Target Karir</div>
        <div class="card-value-group">
          <div class="card-value" style="font-size: 22px;"><?php echo $karir; ?></div>
        </div>
        <div class="progress-container">
          <div class="progress-fill" style="width: 85%; background: var(--accent);"></div>
        </div>
      </div>

      <div class="stat-card-premium">
        <div class="icon-box" style="color: #10b981;">✅</div>
        <div class="card-label">Total Kompetensi</div>
        <div class="card-value-group">
          <div class="card-value"><?php echo $skill_count; ?></div>
          <div class="card-trend" style="background: rgba(16, 185, 129, 0.1); color: #10b981;">+<?php echo $rekomendasi_count; ?> REKOMENDASI</div>
        </div>
        <div class="progress-container">
          <div class="progress-fill" style="width: <?php echo min(100, $skill_count * 10); ?>%; background: #10b981;"></div>
        </div>
      </div>

      <div class="stat-card-premium">
        <div class="icon-box" style="color: var(--warning);">✨</div>
        <div class="card-label">Saran Kurikulum</div>
        <div class="card-value-group">
          <div class="card-value"><?php echo $rekomendasi_count; ?></div>
        </div>
        <div class="progress-container">
          <div class="progress-fill" style="width: 100%; background: var(--warning);"></div>
        </div>
      </div>
    </div>

    <!-- Main Dashboard Body -->
    <div class="premium-dashboard-grid">
      
      <!-- Skill Chart Section -->
      <div class="glass-card" style="padding: 40px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 40px;">
          <div>
            <h2 class="card-title" style="font-size: 20px; margin-bottom: 8px;">📊 Kapabilitas Domain</h2>
            <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Integrasi keahlian berdasarkan standar ITEE.</p>
          </div>
          <div style="padding: 10px; background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: var(--primary);"><path d="M12 20v-6M6 20V10M18 20V4"/></svg>
          </div>
        </div>
        
        <div style="height: 350px; position: relative;">
          <canvas id="skillRadarPremium"></canvas>
        </div>
        
        <div style="margin-top: 40px; display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
          <div style="padding: 20px; background: rgba(15, 23, 42, 0.4); border-radius: 16px; border: 1px solid var(--border-glass);">
            <div style="font-size: 11px; font-weight: 800; color: var(--text-muted); margin-bottom: 4px; text-transform: uppercase;">Average Score</div>
            <div style="font-size: 24px; font-weight: 800; color: var(--text-primary);"><?php echo count($chart_values) > 0 ? round(array_sum($chart_values)/count($chart_values)) : 0; ?>%</div>
          </div>
          <div style="padding: 20px; background: rgba(15, 23, 42, 0.4); border-radius: 16px; border: 1px solid var(--border-glass);">
            <div style="font-size: 11px; font-weight: 800; color: var(--text-muted); margin-bottom: 4px; text-transform: uppercase;">Top Domain</div>
            <div style="font-size: 20px; font-weight: 800; color: var(--accent); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
              <?php 
                if(!empty($chart_labels)){
                  $max_idx = array_search(max($chart_values), $chart_values);
                  echo $chart_labels[$max_idx];
                } else {
                  echo "-";
                }
              ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Recommendations -->
      <div style="display: flex; flex-direction: column; gap: 24px;">
        <div class="glass-card" style="flex: 1; padding: 32px;">
          <h2 class="card-title" style="font-size: 18px; margin-bottom: 24px;">🚀 Rekomendasi Prioritas</h2>
          
          <div style="display: flex; flex-direction: column; gap: 16px;">
            <?php if (empty($top_recommendations)): ?>
              <div style="text-align: center; padding: 40px 20px;">
                <div style="font-size: 40px; margin-bottom: 16px;">📝</div>
                <p style="color: var(--text-muted); font-size: 14px;">Assessment diperlukan untuk hasil AI.</p>
              </div>
            <?php else: ?>
              <?php foreach ($top_recommendations as $r): ?>
              <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: rgba(15, 23, 42, 0.3); border-radius: 16px; border: 1px solid var(--border-glass); transition: all 0.3s ease; cursor: default;" onmouseover="this.style.borderColor='var(--primary)'" onmouseout="this.style.borderColor='var(--border-glass)'">
                <div>
                  <div style="font-size: 14px; font-weight: 700; color: var(--text-primary); margin-bottom: 4px;"><?php echo $r['nama_skill']; ?></div>
                  <div style="font-size: 11px; font-weight: 600; color: var(--text-muted);">Match: <?php echo (int)$r['skor_rekomendasi']; ?>%</div>
                </div>
                <div>
                  <?php 
                    $score = (int)$r['skor_rekomendasi'];
                    if ($score >= 80) echo '<span style="padding: 6px 14px; background: rgba(16, 185, 129, 0.1); color: #10b981; border-radius: 100px; font-size: 10px; font-weight: 800;">CRITICAL</span>';
                    elseif ($score >= 60) echo '<span style="padding: 6px 14px; background: rgba(245, 158, 11, 0.1); color: #f59e0b; border-radius: 100px; font-size: 10px; font-weight: 800;">URGENT</span>';
                    else echo '<span style="padding: 6px 14px; background: rgba(99, 102, 241, 0.1); color: var(--primary); border-radius: 100px; font-size: 10px; font-weight: 800;">GROWTH</span>';
                  ?>
                </div>
              </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <div style="margin-top: 32px;">
            <a href="assessment.php" class="btn btn-primary w-100 py-3 rounded-4 fw-bold shadow-lg" style="letter-spacing: 0.02em;">
              Mulai Assessment Baru →
            </a>
          </div>
        </div>

        <!-- AI Status Badge -->
        <div class="glass-card" style="padding: 24px; background: linear-gradient(135deg, rgba(99, 102, 241, 0.05), rgba(6, 182, 212, 0.05)); border: 1px solid rgba(6, 182, 212, 0.2);">
          <div style="display: flex; gap: 16px; align-items: center;">
            <div style="font-size: 24px;">🤖</div>
            <div>
              <div style="font-size: 13px; font-weight: 800; color: var(--accent); margin-bottom: 4px;">AI PERSONALIZATION</div>
              <p style="font-size: 11px; color: var(--text-secondary); margin: 0; line-height: 1.5;">Model dilatih dengan trend lowongan Teknik Informatika 2024.</p>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</main>

<script>
  // High-End Radar Chart
  const ctxRadar = document.getElementById('skillRadarPremium')?.getContext('2d');
  if (ctxRadar) {
    new Chart(ctxRadar, {
      type: 'radar',
      data: {
        labels: <?php echo json_encode($chart_labels); ?>,
        datasets: [{
          label: 'Domain Skill',
          data: <?php echo json_encode($chart_values); ?>,
          backgroundColor: 'rgba(99, 102, 241, 0.15)',
          borderColor: '#6366f1',
          borderWidth: 3,
          pointBackgroundColor: '#6366f1',
          pointBorderColor: '#fff',
          pointBorderWidth: 2,
          pointRadius: 4,
          pointHoverRadius: 6,
          fill: true
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            backgroundColor: '#1e293b',
            titleFont: { size: 14, weight: 'bold' },
            bodyFont: { size: 13 },
            padding: 16,
            displayColors: false,
            borderColor: 'rgba(255,255,255,0.1)',
            borderWidth: 1
          }
        },
        scales: {
          r: {
            angleLines: { color: 'rgba(255,255,255,0.05)' },
            grid: { color: 'rgba(255,255,255,0.08)' },
            pointLabels: { 
              color: '#94a3b8',
              font: { size: 12, weight: '700', family: "'Outfit', sans-serif" }
            },
            ticks: { 
              display: false,
              stepSize: 20
            },
            suggestedMin: 0,
            suggestedMax: 100
          }
        }
      }
    });
  }
</script>

<?php include '../views/'.$THEME.'/footer.php'; ?>
