<?php
require_once 'config/database.php';
$log = "Checking tables...\n";
$tables_query = mysqli_query($conn, "SHOW TABLES");
$existing_tables = [];
while($row = mysqli_fetch_row($tables_query)) {
    $existing_tables[] = $row[0];
}
$log .= "Existing tables: " . implode(', ', $existing_tables) . "\n";

if (!in_array('rekomendasi', $existing_tables)) {
    $log .= "Table 'rekomendasi' is missing. Creating...\n";
    $sql = "CREATE TABLE rekomendasi (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        skill_id INT NOT NULL,
        skor_rekomendasi INT NOT NULL,
        alasan TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX (user_id),
        INDEX (skill_id)
    )";
    if (mysqli_query($conn, $sql)) {
        $log .= "Table 'rekomendasi' created.\n";
    } else {
        $log .= "Error: " . mysqli_error($conn) . "\n";
    }
} else {
    $log .= "Table 'rekomendasi' exists.\n";
}

file_put_contents('db_debug_log.txt', $log);
echo "Finished. Check db_debug_log.txt";
?>
