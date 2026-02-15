<?php
require_once __DIR__ . '/config/database.php';
$res = mysqli_query($conn, 'SELECT * FROM skills');
while($row = mysqli_fetch_assoc($res)) {
    echo "ID: " . $row['id'] . " | Nama: " . $row['nama_skill'] . " | Domain: " . $row['domain'] . "\n";
}
mysqli_close($conn);
?>
