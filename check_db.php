<?php
require_once 'config/database.php';
$result = mysqli_query($conn, "DESCRIBE users");
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        print_r($row);
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
