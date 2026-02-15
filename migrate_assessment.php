<?php
require_once 'config/database.php';

// 1. Create skill_questions table
$sql = "CREATE TABLE IF NOT EXISTS skill_questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    skill_id INT NOT NULL,
    question_text TEXT NOT NULL,
    option_a VARCHAR(255) NOT NULL,
    option_b VARCHAR(255) NOT NULL,
    option_c VARCHAR(255) NOT NULL,
    option_d VARCHAR(255) NOT NULL,
    correct_option ENUM('a', 'b', 'c', 'd') NOT NULL,
    difficulty ENUM('basic', 'intermediate', 'expert') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (skill_id) REFERENCES skills(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql)) {
    echo "Table skill_questions created successfully.\n";
} else {
    echo "Error creating table: " . mysqli_error($conn) . "\n";
}

// 2. Seed Sample Questions
$questions = [
    // Python (ID: 4)
    [4, "Apa output dari print(type([]) is list)?", "True", "False", "Error", "None", "a", "basic"],
    [4, "Manakah library Python yang digunakan untuk Data Analysis?", "Django", "Pandas", "Flask", "PyQt", "b", "basic"],
    [4, "Bagaimana cara membuat fungsi di Python?", "function myFunction()", "def myFunction():", "create myFunction():", "func myFunction()", "b", "basic"],
    
    // JavaScript (ID: 2)
    [2, "Apa keyword untuk mendeklarasikan variable yang tidak bisa diubah (constant)?", "var", "let", "const", "static", "c", "basic"],
    [2, "Manakah cara yang benar untuk menulis array di JS?", "var colors = 'red', 'green'", "var colors = ['red', 'green']", "var colors = (1:'red', 2:'green')", "var colors = {red, green}", "b", "basic"],
    
    // HTML & CSS (ID: 1)
    [1, "Tag HTML mana yang digunakan untuk membuat link?", "<a>", "<link>", "<a>", "<img>", "a", "basic"],
    [1, "Property CSS mana yang digunakan untuk mengubah warna teks?", "font-color", "text-color", "color", "fg-color", "c", "basic"]
];

foreach ($questions as $q) {
    $skill_id = $q[0];
    $text = mysqli_real_escape_string($conn, $q[1]);
    $oa = mysqli_real_escape_string($conn, $q[2]);
    $ob = mysqli_real_escape_string($conn, $q[3]);
    $oc = mysqli_real_escape_string($conn, $q[4]);
    $od = mysqli_real_escape_string($conn, $q[5]);
    $correct = $q[6];
    $diff = $q[7];

    $check = mysqli_query($conn, "SELECT id FROM skill_questions WHERE question_text = '$text' AND skill_id = $skill_id");
    if (mysqli_num_rows($check) == 0) {
        $insert = "INSERT INTO skill_questions (skill_id, question_text, option_a, option_b, option_c, option_d, correct_option, difficulty) 
                   VALUES ($skill_id, '$text', '$oa', '$ob', '$oc', '$od', '$correct', '$diff')";
        mysqli_query($conn, $insert);
    }
}

echo "Sample questions seeded successfully.\n";
?>
