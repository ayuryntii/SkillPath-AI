<?php
require_once 'config/database.php';

$sql = "CREATE TABLE IF NOT EXISTS rekomendasi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    skill_id INT NOT NULL,
    skor_rekomendasi INT NOT NULL,
    alasan TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql)) {
    echo "Table 'rekomendasi' is ready.\n";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "\n";
}
?>
