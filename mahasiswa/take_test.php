<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/auth.php';
require_once '../lib/functions.php';
requireAuth();
require_once '../lib/Recommendation.php';

$user_id = $_SESSION['user_id'];
$skill_id = isset($_GET['skill_id']) ? (int)$_GET['skill_id'] : 0;

if (!$skill_id) {
    header("Location: assessment.php");
    exit;
}

// Fetch skill info
$skill_res = mysqli_query($conn, "SELECT nama_skill FROM skills WHERE id = $skill_id");
$skill = mysqli_fetch_assoc($skill_res);

if (!$skill) {
    header("Location: assessment.php");
    exit;
}

// Fetch questions
$questions_res = mysqli_query($conn, "SELECT * FROM skill_questions WHERE skill_id = $skill_id ORDER BY RAND() LIMIT 5");
$questions = [];
while ($row = mysqli_fetch_assoc($questions_res)) {
    $questions[] = $row;
}

if (empty($questions)) {
    // If no questions, just give them basic score for now or alert
    $_SESSION['test_error'] = "Belum ada pertanyaan untuk skill ini.";
    header("Location: assessment.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $score = 0;
    $total = count($questions);
    
    foreach ($questions as $q) {
        $q_id = $q['id'];
        $user_ans = $_POST['q_' . $q_id] ?? '';
        if ($user_ans === $q['correct_option']) {
            $score++;
        }
    }
    
    $final_score = ($score / $total) * 100;
    
    // Save to assessment table
    mysqli_query($conn, "DELETE FROM assessment WHERE user_id = $user_id AND skill_id = $skill_id");
    mysqli_query($conn, "INSERT INTO assessment (user_id, skill_id, skor) VALUES ($user_id, $skill_id, $final_score)");

    // Save detailed answers
    mysqli_query($conn, "DELETE FROM assessment_answers WHERE user_id = $user_id AND skill_id = $skill_id");
    foreach ($questions as $q) {
        $q_id = $q['id'];
        $user_ans = $_POST['q_' . $q_id] ?? '';
        $is_correct = ($user_ans === $q['correct_option']) ? 1 : 0;
        $user_ans_escaped = mysqli_real_escape_string($conn, $user_ans);
        mysqli_query($conn, "INSERT INTO assessment_answers (user_id, skill_id, question_id, user_answer, is_correct) 
                            VALUES ($user_id, $skill_id, $q_id, '$user_ans_escaped', $is_correct)");
    }
    
    // Auto-update recommendations based on new test result
    Recommendation::generate($user_id, $conn);
    
    $_SESSION['test_success'] = "Anda menyelesaikan tes {$skill['nama_skill']} dengan skor " . round($final_score) . "%";
    header("Location: assessment.php");
    exit;
}

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php';
?>

<main class="main-content">
  <div class="content-wrapper">
    <div class="page-header">
      <h1>Skill Test: <?php echo $skill['nama_skill']; ?> 🎯</h1>
      <p>Buktikan kemampuan Anda untuk mendapatkan rekomendasi yang lebih akurat.</p>
    </div>

    <div class="glass-card" style="max-width: 800px; margin: 0 auto;">
      <form method="POST">
        <div style="display: flex; flex-direction: column; gap: 40px;">
          <?php foreach ($questions as $i => $q): ?>
          <div class="question-block">
            <h3 style="font-size: 18px; margin-bottom: 20px; color: var(--text-primary);">
              <?php echo ($i+1) . '. ' . $q['question_text']; ?>
            </h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
              <?php foreach (['a', 'b', 'c', 'd'] as $opt): ?>
              <div class="selection-chip">
                <input type="radio" name="q_<?php echo $q['id']; ?>" id="q_<?php echo $q['id'].$opt; ?>" value="<?php echo $opt; ?>" required>
                <label for="q_<?php echo $q['id'].$opt; ?>" style="padding: 16px; min-width: unset; text-transform: none; text-align: left; align-items: flex-start;">
                  <span style="font-weight: 800; color: var(--accent); margin-bottom: 4px;"><?php echo strtoupper($opt); ?>.</span>
                  <?php echo $q['option_'.$opt]; ?>
                </label>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <hr style="border: 0; border-top: 1px solid var(--border-glass); opacity: 0.5;">
          <?php endforeach; ?>
        </div>

        <div style="margin-top: 40px; display: flex; justify-content: flex-end; gap: 16px;">
          <a href="assessment.php" class="btn btn-outline">Batal</a>
          <button type="submit" class="btn btn-primary">Kirim Jawaban 🚀</button>
        </div>
      </form>
    </div>
  </div>
</main>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
