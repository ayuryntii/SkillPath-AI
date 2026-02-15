<?php
require_once __DIR__ . '/config/database.php';
$result = mysqli_query($conn, "SELECT * FROM skills");
while($row = mysqli_fetch_assoc($result)) echo $row['id'] . ": " . $row['nama_skill'] . PHP_EOL;
mysqli_close($conn);
?>
