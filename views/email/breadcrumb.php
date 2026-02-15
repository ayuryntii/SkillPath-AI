<!-- Breadcrumb navigation -->
<nav class="breadcrumb">
  <a href="<?php echo $BASE_PATH; ?>">Home</a>
  <?php if (isset($_SESSION['role'])): ?>
    <span> / </span>
    <a href="<?php echo $BASE_PATH; ?>/<?php echo $_SESSION['role']; ?>/index.php"><?php echo ucfirst($_SESSION['role']); ?> Dashboard</a>
  <?php endif; ?>
</nav>
