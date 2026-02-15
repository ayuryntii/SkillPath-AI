<nav class="topnav">
  <div class="topnav-left d-flex align-items-center gap-3">
    <div class="theme-switcher-wrapper">
      <button onclick="toggleTheme()" class="theme-toggle-btn" id="theme-toggle" title="Switch Theme">
        <svg class="sun-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
        <svg class="moon-icon" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
      </button>
    </div>
    <h4><?php 
      $role = $_SESSION['role'] ?? 'Guest';
      echo getRoleLabel($role); 
    ?></h4>
  </div>

  <script>
    function toggleTheme() {
      const isDark = document.documentElement.classList.toggle('dark-theme');
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
    }
  </script>
  
  <div class="topnav-right">
    <div class="topnav-user-profile">
      <div class="user-info-text d-none d-md-block">
        <span class="user-email">
          <?php echo htmlspecialchars($_SESSION['email'] ?? 'System Admin'); ?>
        </span>
        <span class="user-role-badge">
          <?php echo strtoupper(getRoleLabel($_SESSION['role'] ?? 'offline')); ?>
        </span>
      </div>
      <div class="user-avatar text-white">
        <?php echo strtoupper(substr($_SESSION['email'] ?? 'A', 0, 1)); ?>
      </div>
    </div>
  </div>
</nav>
