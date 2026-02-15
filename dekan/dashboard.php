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
    
    <!-- Welcome Section -->
    <div class="page-header">
      <h1>Welcome, Dekan! 🏛️</h1>
      <p>Dashboard monitoring Fakultas Teknik & Teknologi Informasi</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid-enhanced">
      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--primary-light)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <div class="stat-label">Total Mahasiswa</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">1,245</span>
          <span class="stat-trend trend-up">Active</span>
        </div>
      </div>

      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--accent)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
        </div>
        <div class="stat-label">Program Studi</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">5</span>
        </div>
      </div>

      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--success)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-label">Total Dosen</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">87</span>
        </div>
      </div>

      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--warning)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="stat-label">Akreditasi</div>
        <div class="stat-value-wrapper">
          <span class="stat-number" style="color: var(--success)">A</span>
        </div>
      </div>
    </div>

    <!-- Faculty Overview -->
    <div class="dashboard-card glass-card">
      <div class="card-header">
        <h2 class="card-title">Program Studi Overview</h2>
      </div>
      <div class="card-body">
        <div style="overflow-x: auto;">
          <table class="table" style="width: 100%; border-collapse: collapse;">
            <thead>
              <tr style="text-align: left; background: rgba(255,255,255,0.03);">
                <th style="padding: 16px;">Program Studi</th>
                <th style="padding: 16px;">Mahasiswa</th>
                <th style="padding: 16px;">Dosen</th>
                <th style="padding: 16px;">Avg IPK</th>
                <th style="padding: 16px;">Status</th>
              </tr>
            </thead>
            <tbody>
              <tr style="border-bottom: 1px solid var(--border-glass);">
                <td style="padding: 16px; font-weight: 600;">Teknik Informatika</td>
                <td style="padding: 16px;">245</td>
                <td style="padding: 16px;">18</td>
                <td style="padding: 16px;">3.52</td>
                <td style="padding: 16px;"><span class="badge badge-success">UNGGUL</span></td>
              </tr>
              <tr style="border-bottom: 1px solid var(--border-glass);">
                <td style="padding: 16px; font-weight: 600;">Teknik Elektro</td>
                <td style="padding: 16px;">198</td>
                <td style="padding: 16px;">15</td>
                <td style="padding: 16px;">3.48</td>
                <td style="padding: 16px;"><span class="badge badge-success">UNGGUL</span></td>
              </tr>
              <tr>
                <td style="padding: 16px; font-weight: 600;">Sistem Informasi</td>
                <td style="padding: 16px;">312</td>
                <td style="padding: 16px;">22</td>
                <td style="padding: 16px;">3.45</td>
                <td style="padding: 16px;"><span class="badge badge-warning">BAIK</span></td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- AI Banner -->
    <div class="ai-insights-banner">
      <div class="ai-icon-large">🤖</div>
      <div class="ai-insights-content">
        <h3 class="ai-insights-title">AI Faculty Insights</h3>
        <p class="ai-insights-text">
          Berdasarkan analisis data, Teknik Informatika menunjukkan tren positif dalam adopsi teknologi AI 
          dengan 85% mahasiswa memilih career path di bidang AI dan Data Science. Rekomendasi: 
          tingkatkan fasilitas lab AI untuk mendukung riset fakultas.
        </p>
      </div>
    </div>

  </div>
</main>

<?php include '../views/'.$THEME.'/footer.php'; ?>
