<?php
require_once 'config/database.php';
$result = mysqli_query($conn, "SHOW TABLES");
echo "Tables in database:\n";
while($row = mysqli_fetch_row($result)) {
    echo "- " . $row[0] . "\n";
    $desc = mysqli_query($conn, "DESCRIBE " . $row[0]);
    while($field = mysqli_fetch_assoc($desc)) {
        echo "  " . $field['Field'] . " (" . $field['Type'] . ")\n";
    }
}
?>
