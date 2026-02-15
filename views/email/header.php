<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SkillPath AI - Admin Dashboard</title>

<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Custom CSS -->
<link rel="stylesheet" href="<?php echo $BASE_PATH; ?>/assets/<?php echo $THEME; ?>/css/theme.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="<?php echo $BASE_PATH; ?>/assets/<?php echo $THEME; ?>/css/layout.css?v=<?php echo time(); ?>">
<link rel="stylesheet" href="<?php echo $BASE_PATH; ?>/assets/<?php echo $THEME; ?>/css/components.css?v=<?php echo time(); ?>">

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Fast theme initialization to prevent flickrs
  (function() {
    const savedTheme = localStorage.getItem('theme') || 'dark';
    if (savedTheme === 'dark') {
      document.documentElement.classList.add('dark-theme');
    } else {
      document.documentElement.classList.remove('dark-theme');
    }
  })();
</script>
</head>
<body class="<?php echo ($THEME === 'email') ? '' : ''; // Logic moved to JS for speed ?>">
