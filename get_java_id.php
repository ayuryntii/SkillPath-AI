<?php
require_once __DIR__ . '/config/database.php';
$res = mysqli_query($conn, "SELECT id FROM skills WHERE nama_skill = 'Java Programming'");
$row = mysqli_fetch_assoc($res);
echo $row['id'];
mysqli_close($conn);
?>
