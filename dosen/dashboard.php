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
    
    <!-- Header Section -->
    <div class="page-header">
      <h1>Welcome, Dosen! 👨‍🏫</h1>
      <p>Panel bimbingan akademik dan monitoring kompetensi mahasiswa.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid-enhanced">
      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--primary-light)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-label">Mahasiswa Bimbingan</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">42</span>
          <span class="stat-trend trend-up">Active</span>
        </div>
      </div>

      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--accent)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="stat-label">Sesi Konsultasi</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">12</span>
          <span class="stat-trend trend-up">This Month</span>
        </div>
      </div>

      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--warning)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div class="stat-label">Rata-rata IPK</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">3.38</span>
        </div>
      </div>
    </div>

    <!-- Main Grid -->
    <div class="dashboard-grid">
      
      <!-- Monitoring Bimbingan -->
      <div class="dashboard-card glass-card">
        <div class="card-header">
          <h2 class="card-title">Daftar Mahasiswa Bimbingan</h2>
        </div>
        <div class="card-body">
          <div style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse;">
              <thead>
                <tr style="text-align: left; background: rgba(255,255,255,0.03);">
                  <th style="padding: 12px;">Nama</th>
                  <th style="padding: 12px;">Semester</th>
                  <th style="padding: 12px;">Progress</th>
                  <th style="padding: 12px;">Status</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid var(--border-glass);">
                  <td style="padding: 12px; font-weight: 600;">Aditya Pratama</td>
                  <td style="padding: 12px;">5</td>
                  <td style="padding: 12px;">
                    <div class="stat-progress">
                      <div class="progress-bar-mini" style="width: 85%;"></div>
                    </div>
                  </td>
                  <td style="padding: 12px;"><span class="badge badge-success">OK</span></td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border-glass);">
                  <td style="padding: 12px; font-weight: 600;">Budi Santoso</td>
                  <td style="padding: 12px;">7</td>
                  <td style="padding: 12px;">
                    <div class="stat-progress">
                      <div class="progress-bar-mini" style="width: 65%;"></div>
                    </div>
                  </td>
                  <td style="padding: 12px;"><span class="badge badge-warning">Needs Review</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Quick Actions -->
      <div class="dashboard-card glass-card">
        <div class="card-header">
          <h2 class="card-title">Quick Actions</h2>
        </div>
        <div class="card-body" style="display: flex; flex-direction: column; gap: 16px;">
          <a href="#" class="btn btn-primary" style="width: 100%;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Input Nilai Assessment
          </a>
          <a href="#" class="btn btn-outline" style="width: 100%;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            Jadwal Konsultasi
          </a>
          <a href="#" class="btn btn-outline" style="width: 100%;">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            Export Laporan
          </a>
        </div>
      </div>

    </div>

    <!-- AI Banner -->
    <div class="ai-insights-banner">
      <div class="ai-icon-large">💡</div>
      <div class="ai-insights-content">
        <h3 class="ai-insights-title">Advisor Insight</h3>
        <p class="ai-insights-text">
          Sistem mendeteksi 3 mahasiswa bimbingan Anda memerlukan intervensi pada mata kuliah **Matematika Lanjut**. 
          AI merekomendasikan sesi bimbingan khusus minggu ini.
        </p>
      </div>
    </div>

  </div>
</main>

<?php include '../views/'.$THEME.'/footer.php'; ?>
