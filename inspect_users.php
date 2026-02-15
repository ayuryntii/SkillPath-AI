<?php
$conn = mysqli_connect('localhost', 'root', '', 'db_skill_rekomendasi_ti');
if (!$conn) die("Connect failed");
$result = mysqli_query($conn, 'DESCRIBE users');
while($row = mysqli_fetch_assoc($result)) {
    echo $row['Field'] . " - " . $row['Type'] . " - " . $row['Null'] . " - " . $row['Key'] . "\n";
}
mysqli_close($conn);
