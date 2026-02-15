<?php
require_once __DIR__ . '/config/database.php';
$tables = ['mahasiswa_profile', 'skills', 'skill_questions', 'assessment', 'rekomendasi'];
foreach ($tables as $table) {
    echo "--- Table: $table ---\n";
    $result = mysqli_query($conn, "DESCRIBE $table");
    while($row = mysqli_fetch_assoc($result)) {
        echo "Field: {$row['Field']}, Type: {$row['Type']}, Null: {$row['Null']}, Key: {$row['Key']}, Default: {$row['Default']}, Extra: {$row['Extra']}\n";
    }
    echo "\n";
}
?>
