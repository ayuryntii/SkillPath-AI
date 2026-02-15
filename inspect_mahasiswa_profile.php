<?php
require_once __DIR__ . '/config/database.php';
$table = 'mahasiswa_profile';
echo "--- Table: $table ---\n";
$result = mysqli_query($conn, "DESCRIBE $table");
while($row = mysqli_fetch_assoc($result)) {
    echo "Field: {$row['Field']}, Type: {$row['Type']}\n";
}
?>
