<footer class="footer">
  <?php
  $footer_text_query = mysqli_query($conn, "SELECT setting_value FROM settings WHERE setting_key='footer_text'");
  $footer_text = mysqli_fetch_array($footer_text_query)[0] ?? '© 2026 - Skill Rec Kelompok 1';
  ?>
  <p><?php echo htmlspecialchars($footer_text); ?></p>
</footer>
</body>
</html>
