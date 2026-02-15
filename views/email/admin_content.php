<?php
// Modern Professional SVG Icons
$icon_users = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>';
$icon_grad = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>';
$icon_settings = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>';
$icon_ai = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>';
$icon_plus = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>';
$icon_chart = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>';
$icon_logout = '<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>';

// Fetch Real Data
$total_users = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM users"))[0];
$total_mahasiswa = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='mahasiswa'"))[0];
$total_admins = mysqli_fetch_array(mysqli_query($conn, "SELECT COUNT(*) FROM users WHERE role='admin'"))[0];

// Fetch AI/System Status from Settings or default
$ai_status_query = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key='maintenance_mode'");
$ai_status_val = mysqli_fetch_array($ai_status_query)[0] ?? 'off';
$ai_status = ($ai_status_val === 'on' ? 'Maintenance' : 'Active');
?>

<main class="main-content">
  <div class="content-wrapper">
    
    <!-- Hero Welcome Section -->
    <div class="admin-welcome-hero">
      <div class="welcome-content">
        <h1 class="welcome-title">Selamat Datang, Admin</h1>
        <p class="welcome-subtitle" style="font-size: 18px; color: rgba(255,255,255,0.7); max-width: 600px;">
          Intelligence Engine <span style="color: var(--primary); font-weight: 800;">SkillPath AI</span> aktif. 
          Anda memiliki kontrol penuh atas bimbingan karir untuk <strong><?php echo $total_mahasiswa; ?></strong> mahasiswa.
        </p>
        <div class="ai-status-pill mt-4">
          <div class="ai-status-dot"></div>
          Status Sistem: <?php echo $ai_status; ?>
        </div>
      </div>
      <div class="hero-visual-accent d-none d-lg-block">
        <div style="font-size: 80px; filter: drop-shadow(0 0 20px var(--primary)); opacity: 0.8;">🚀</div>
      </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid-enhanced mb-5">
      <div class="stat-card-premium">
        <div class="icon-box">
          <?php echo $icon_users; ?>
        </div>
        <div class="card-label">Total Pengguna</div>
        <div class="card-value-group">
          <span class="card-value"><?php echo $total_users; ?></span>
          <span class="card-trend trend-up">Aktif</span>
        </div>
        <div class="progress-container">
          <div class="progress-fill" style="width: 85%"></div>
        </div>
      </div>

      <div class="stat-card-premium">
        <div class="icon-box" style="background: rgba(14, 165, 233, 0.1); color: var(--accent)">
          <?php echo $icon_grad; ?>
        </div>
        <div class="card-label">Mahasiswa</div>
        <div class="card-value-group">
          <span class="card-value"><?php echo $total_mahasiswa; ?></span>
          <span class="card-trend trend-up">Terdaftar</span>
        </div>
        <div class="progress-container">
          <div class="progress-fill" style="width: 70%; background: var(--accent)"></div>
        </div>
      </div>

      <div class="stat-card-premium">
        <div class="icon-box" style="background: rgba(245, 158, 11, 0.1); color: var(--warning)">
          <?php echo $icon_settings; ?>
        </div>
        <div class="card-label">Admin & Staf</div>
        <div class="card-value-group">
          <span class="card-value"><?php echo $total_admins; ?></span>
          <span class="card-trend trend-neutral">Master</span>
        </div>
        <div class="progress-container">
          <div class="progress-fill" style="width: 100%; background: var(--warning)"></div>
        </div>
      </div>

      <div class="stat-card-premium">
        <div class="icon-box" style="background: rgba(139, 92, 246, 0.1); color: var(--secondary)">
          <?php echo $icon_ai; ?>
        </div>
        <div class="card-label">Sistem Status</div>
        <div class="card-value-group">
          <span class="card-value" style="font-size: 24px; color: var(--success)"><?php echo $ai_status; ?></span>
        </div>
        <div class="progress-container">
          <div class="progress-fill" style="width: 100%; background: var(--success)"></div>
        </div>
      </div>
    </div>

    <!-- Main Grid -->
    <div class="premium-dashboard-grid mb-5">
      <!-- Analytics -->
      <div class="glass-card">
        <div class="card-header border-0 pb-4">
          <h2 class="card-title m-0">
            <span style="color: var(--primary)"><?php echo $icon_chart; ?></span>
            Statistik Aktivitas
          </h2>
        </div>
        <div class="card-body p-0">
          <canvas id="analyticsChart" style="max-height: 280px; width: 100%;"></canvas>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="glass-card">
        <div class="card-header border-0 pb-4">
          <h2 class="card-title m-0">⚡ Akses Cepat</h2>
        </div>
        <div class="card-body p-0">
          <div class="action-buttons-grid-modern">
            <a href="users_add.php" class="action-card-btn">
              <div class="icon-box"><?php echo $icon_plus; ?></div>
              <span>Tambah User</span>
            </a>
            <a href="users.php" class="action-card-btn">
              <div class="icon-box" style="background: rgba(14, 165, 233, 0.1); color: var(--accent)"><?php echo $icon_chart; ?></div>
              <span>Data User</span>
            </a>
            <a href="settings.php" class="action-card-btn">
              <div class="icon-box" style="background: rgba(245, 158, 11, 0.1); color: var(--warning)"><?php echo $icon_settings; ?></div>
              <span>Settings</span>
            </a>
            <a href="../logout.php" class="action-card-btn" style="border-color: rgba(239, 68, 68, 0.2);">
              <div class="icon-box" style="background: rgba(239, 68, 68, 0.1); color: var(--danger)"><?php echo $icon_logout; ?></div>
              <span>Keluar</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- AI Banner Overlay -->
    <div class="ai-insights-banner overflow-hidden position-relative">
      <div class="position-absolute end-0 top-0 opacity-10" style="font-size: 150px; transform: rotate(15deg) translate(20px, -20px);">🤖</div>
      <div class="ai-icon-large">✨</div>
      <div class="ai-insights-content">
        <h3 class="ai-insights-title" style="color: #fff;">Intelligence Engine Ready</h3>
        <p class="ai-insights-text" style="color: rgba(255,255,255,0.7);">
          Sistem rekomendasi memproses data kurikulum ITEE 2024. 
          Akurasi jalur pembelajaran saat ini berada di angka <span class="badge bg-primary" style="background: var(--primary);">98.4%</span>.
        </p>
      </div>
      <a href="users.php" class="btn btn-primary px-4 py-2 rounded-pill fw-bold">Detail Sistem →</a>
    </div>

  </div>
</main>

<script>
  // Chart.js Configuration
  const ctxAnalytics = document.getElementById('analyticsChart')?.getContext('2d');
  if (ctxAnalytics) {
    new Chart(ctxAnalytics, {
      type: 'line',
      data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
        datasets: [{
          label: 'Activity',
          data: [12, 19, 15, 25, 22, 30, 28],
          borderColor: '#818cf8',
          backgroundColor: 'rgba(129, 140, 248, 0.1)',
          fill: true,
          tension: 0.4,
          borderWidth: 3,
          pointRadius: 4,
          pointBackgroundColor: '#818cf8'
        }]
      },
      options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#64748b' } },
          y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#64748b' } }
        }
      }
    });
  }
</script>
