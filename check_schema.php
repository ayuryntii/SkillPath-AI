<?php
require_once 'config/database.php';
$result = mysqli_query($conn, "DESCRIBE users");
while($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
?>
