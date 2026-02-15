<?php
require_once __DIR__ . '/../vendor/autoload.php';
date_default_timezone_set('Asia/Jakarta');
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();
// Now access vars via $_ENV or getenv()
$DB_HOST = $_ENV['DB_HOST'] ?? 'localhost';
$DB_PORT = (int) ($_ENV['DB_PORT'] ?? 3306);
$DB_NAME = $_ENV['DB_NAME'] ?? 'db_skill_rekomendasi_ti';
$DB_USER = $_ENV['DB_USER'] ?? 'root';
$DB_PASS = $_ENV['DB_PASSWORD'] ?? '';
$BASE_PATH = $_ENV['BASE_PATH'] ?? '';
define('BASE_URL', $BASE_PATH);
$THEME = $_ENV['THEME'] ?? '';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if (!$conn) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}

?>
