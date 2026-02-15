require_once __DIR__ . '/config/database.php';
$result = mysqli_query($conn, "SELECT id, nama_skill FROM skills");
$skills = [];
while($row = mysqli_fetch_assoc($result)) {
    $skills[] = $row;
}
echo json_encode($skills, JSON_PRETTY_PRINT);
mysqli_close($conn);
?>
