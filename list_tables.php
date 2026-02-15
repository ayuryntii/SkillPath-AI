<?php
$conn = mysqli_connect('localhost', 'root', '', 'db_skill_rekomendasi_ti');
if (!$conn) die("Connection failed: " . mysqli_connect_error());
$result = mysqli_query($conn, "SHOW TABLES");
while($row = mysqli_fetch_row($result)) echo $row[0] . PHP_EOL;
mysqli_close($conn);
?>
