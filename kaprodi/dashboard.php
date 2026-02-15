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
      <h1>Welcome, Kaprodi! 🎓</h1>
      <p>Dashboard monitoring program studi Teknik Informatika</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid-enhanced">
      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--primary-light)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-label">Total Mahasiswa</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">245</span>
          <span class="stat-trend trend-up">Active</span>
        </div>
      </div>

      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--accent)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
        </div>
        <div class="stat-label">Total Dosen</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">18</span>
        </div>
      </div>

      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--success)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <div class="stat-label">Avg IPK</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">3.52</span>
        </div>
      </div>

      <div class="stat-card glass-card">
        <div class="stat-icon-wrapper" style="color: var(--warning)">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="stat-label">Completion Rate</div>
        <div class="stat-value-wrapper">
          <span class="stat-number">87%</span>
        </div>
      </div>
    </div>

    <!-- Main Grid -->
    <div class="dashboard-grid">
      
      <!-- Career Targets -->
      <div class="dashboard-card glass-card">
        <div class="card-header">
          <h2 class="card-title">Top Career Targets</h2>
        </div>
        <div class="card-body">
          <div style="overflow-x: auto;">
            <table class="table" style="width: 100%; border-collapse: collapse;">
              <thead>
                <tr style="text-align: left; background: rgba(255,255,255,0.03);">
                  <th style="padding: 12px;">Career</th>
                  <th style="padding: 12px;">Students</th>
                  <th style="padding: 12px;">Percentage</th>
                </tr>
              </thead>
              <tbody>
                <tr style="border-bottom: 1px solid var(--border-glass);">
                  <td style="padding: 12px;">AI Engineer</td>
                  <td style="padding: 12px;">78</td>
                  <td style="padding: 12px;"><span class="badge badge-success">32%</span></td>
                </tr>
                <tr style="border-bottom: 1px solid var(--border-glass);">
                  <td style="padding: 12px;">Full Stack Developer</td>
                  <td style="padding: 12px;">65</td>
                  <td style="padding: 12px;"><span class="badge badge-warning">27%</span></td>
                </tr>
                <tr>
                  <td style="padding: 12px;">Data Scientist</td>
                  <td style="padding: 12px;">52</td>
                  <td style="padding: 12px;"><span class="badge" style="background: rgba(99, 102, 241, 0.1); color: var(--primary-light);">21%</span></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Skill Distribution -->
      <div class="dashboard-card glass-card">
        <div class="card-header">
          <h2 class="card-title">Skill Distribution</h2>
        </div>
        <div class="card-body">
          <div style="display: flex; flex-direction: column; gap: 20px;">
            <div class="form-group">
              <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 13px; font-weight: 600;">Machine Learning</span>
                <span style="font-size: 13px; font-weight: 700; color: var(--accent);">85%</span>
              </div>
              <div class="stat-progress">
                <div class="progress-bar-mini" style="width: 85%; background: var(--accent);"></div>
              </div>
            </div>
            <div class="form-group">
              <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 13px; font-weight: 600;">Web Development</span>
                <span style="font-size: 13px; font-weight: 700; color: var(--primary-light);">92%</span>
              </div>
              <div class="stat-progress">
                <div class="progress-bar-mini" style="width: 92%;"></div>
              </div>
            </div>
            <div class="form-group">
              <div style="display: flex; justify-content: space-between; margin-bottom: 8px;">
                <span style="font-size: 13px; font-weight: 600;">Mobile Development</span>
                <span style="font-size: 13px; font-weight: 700; color: var(--warning);">68%</span>
              </div>
              <div class="stat-progress">
                <div class="progress-bar-mini" style="width: 68%; background: var(--warning);"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- AI Insights Banner -->
    <div class="ai-insights-banner">
      <div class="ai-icon-large">💡</div>
      <div class="ai-insights-content">
        <h3 class="ai-insights-title">Program Strategy</h3>
        <p class="ai-insights-text">
          Tingginya minat mahasiswa pada **Machine Learning** menunjukkan kesiapan kurikulum terhadap industri 4.0. 
          Disarankan untuk menambah kuota praktikum pada semester mendatang.
        </p>
      </div>
    </div>

  </div>
</main>

<?php include '../views/'.$THEME.'/footer.php'; ?>
