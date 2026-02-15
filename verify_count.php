<?php
require_once 'config/database.php';
$r = mysqli_query($conn, "SELECT COUNT(*) as total FROM skill_questions");
$row = mysqli_fetch_assoc($r);
echo "Total Questions: " . $row['total'] . "\n";
$r2 = mysqli_query($conn, "SELECT COUNT(DISTINCT skill_id) as skills FROM skill_questions");
$row2 = mysqli_fetch_assoc($r2);
echo "Skills Covered: " . $row2['skills'] . " / 12\n";
?>
