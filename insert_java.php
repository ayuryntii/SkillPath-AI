require_once __DIR__ . '/config/database.php';
$sql = "INSERT INTO skills (nama_skill, kategori, domain, level) VALUES ('Java Programming', 'Hard', 'Web', 'Intermediate')";
if (mysqli_query($conn, $sql)) {
    echo "Inserted ID: " . mysqli_insert_id($conn);
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);
?>
