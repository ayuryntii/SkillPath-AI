<aside class="sidebar">
  <div class="sidebar-brand">
    <?php
    $site_name_query = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key='site_name'");
    $site_name = mysqli_fetch_array($site_name_query)[0] ?? 'SkillPath AI';
    ?>
    <span><?php echo htmlspecialchars($site_name); ?></span>
    <small>Faculty of Information Technology</small>
  </div>

  <ul class="sidebar-menu">
    <?php 
    $current_page = basename($_SERVER['PHP_SELF']);
    $menuConfig = loadMenuConfig();
    $userRole = $_SESSION['role'] ?? 'mahasiswa';
    $roleMenu = $menuConfig['roles'][$userRole]['menu'] ?? [];

    foreach ($roleMenu as $item): 
        $isActive = ($current_page == basename($item['url'])) ? 'active' : '';
    ?>
      <li>
        <a href="<?php echo $BASE_PATH; ?>/<?php echo $item['url']; ?>" class="<?php echo $isActive; ?>">
          <?php echo getIconSvg($item['icon']); ?>
          <?php echo htmlspecialchars($item['title']); ?>
        </a>
      </li>
    <?php endforeach; ?>
    
    <li class="sidebar-footer">
      <a href="<?php echo $BASE_PATH; ?>/logout.php" class="logout-link">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        Logout
      </a>
    </li>
  </ul>
</aside>
