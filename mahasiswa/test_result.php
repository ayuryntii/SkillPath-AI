<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/auth.php';
require_once '../lib/functions.php';
requireAuth();

$user_id = $_SESSION['user_id'];
$skill_id = isset($_GET['skill_id']) ? (int)$_GET['skill_id'] : 0;

if (!$skill_id) {
    header("Location: assessment.php");
    exit;
}

// Fetch skill info
$skill_res = mysqli_query($conn, "SELECT nama_skill FROM skills WHERE id = $skill_id");
$skill = mysqli_fetch_assoc($skill_res);

// Fetch score
$score_res = mysqli_query($conn, "SELECT skor FROM assessment WHERE user_id = $user_id AND skill_id = $skill_id");
$score_data = mysqli_fetch_assoc($score_res);
$score = $score_data ? (int)$score_data['skor'] : null;

if ($score === null) {
    header("Location: assessment.php");
    exit;
}

// Fetch detailed answers
$details_query = "
    SELECT aa.*, sq.question_text, sq.option_a, sq.option_b, sq.option_c, sq.option_d, sq.correct_option
    FROM assessment_answers aa
    JOIN skill_questions sq ON aa.question_id = sq.id
    WHERE aa.user_id = $user_id AND aa.skill_id = $skill_id
";
$details_res = mysqli_query($conn, $details_query);
$details = [];
while ($row = mysqli_fetch_assoc($details_res)) {
    $details[] = $row;
}

function getLevelInfo($score) {
    if ($score <= 40) return ['label' => 'Basic', 'color' => '#f59e0b', 'msg' => 'Terus belajar! Tingkatkan pemahaman konsep dasar agar pondasimu lebih kuat.'];
    if ($score <= 75) return ['label' => 'Intermediate', 'color' => '#06b6d4', 'msg' => 'Bagus! Kamu sudah memahami konsep utama. Coba eksplorasi kasus yang lebih kompleks.'];
    return ['label' => 'Expert', 'color' => '#10b981', 'msg' => 'Luar biasa! Kamu memiliki penguasaan yang sangat baik di bidang ini. Siap untuk tantangan industri!'];
}

$level = getLevelInfo($score);

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php';
?>

<main class="main-content">
  <div class="content-wrapper">
    <div class="page-header">
      <h1>Hasil Assessment: <?php echo $skill['nama_skill']; ?> 📊</h1>
      <p>Berikut adalah hasil analisis kompetensi Anda berdasarkan tes yang telah diselesaikan.</p>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 32px; align-items: start;">
      
      <!-- Summary Card -->
      <div class="glass-card" style="text-align: center; padding: 40px; position: sticky; top: 100px;">
        <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.05); border-radius: 20px; display: flex; align-items: center; justify-content: center; font-size: 32px; margin: 0 auto 24px;">
          ✨
        </div>
        
        <h2 style="font-size: 18px; font-weight: 800; color: var(--text-primary); margin-bottom: 4px;">Skor Kompetensi</h2>
        <div style="font-size: 48px; font-weight: 900; background: linear-gradient(135deg, var(--primary-light), var(--accent)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 12px;">
          <?php echo $score; ?>%
        </div>
        
        <div style="display: inline-block; padding: 6px 12px; background: <?php echo $level['color']; ?>20; color: <?php echo $level['color']; ?>; border-radius: 100px; font-weight: 800; font-size: 12px; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 24px;">
          Level: <?php echo $level['label']; ?>
        </div>

        <div style="background: rgba(255,255,255,0.02); border: 1px solid var(--border-glass); padding: 16px; border-radius: 16px; margin-bottom: 32px;">
          <p style="color: var(--text-secondary); font-size: 14px; line-height: 1.6; margin: 0;">
            <?php echo $level['msg']; ?>
          </p>
        </div>

        <div style="display: flex; flex-direction: column; gap: 12px;">
          <a href="take_test.php?skill_id=<?php echo $skill_id; ?>" class="btn btn-primary" style="width: 100%;">Ulangi Tes 🔄</a>
          <a href="assessment.php" class="btn btn-outline" style="width: 100%;">Kembali ke List</a>
        </div>
      </div>

      <!-- Detailed Breakdown -->
      <div style="display: flex; flex-direction: column; gap: 24px;">
        <h3 style="font-size: 20px; font-weight: 700; color: var(--text-primary); margin-bottom: 8px;">Detail Jawaban</h3>
        
        <?php if (empty($details)): ?>
          <div class="glass-card" style="padding: 24px; text-align: center; color: var(--text-muted);">
            Detail jawaban belum tersedia untuk tes ini. Silakan ulangi tes untuk melihat riwayat jawaban.
          </div>
        <?php else: ?>
          <?php foreach ($details as $i => $d): ?>
            <div class="glass-card" style="padding: 24px; border-left: 4px solid <?php echo $d['is_correct'] ? 'var(--success)' : 'var(--danger)'; ?>;">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 16px;">
                <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); line-height: 1.5;">
                  <?php echo ($i+1) . '. ' . $d['question_text']; ?>
                </h4>
                <span style="font-size: 12px; font-weight: 800; color: <?php echo $d['is_correct'] ? 'var(--success)' : 'var(--danger)'; ?>; text-transform: uppercase;">
                  <?php echo $d['is_correct'] ? '✅ Benar' : '❌ Salah'; ?>
                </span>
              </div>
              
              <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                <?php foreach (['a', 'b', 'c', 'd'] as $opt): 
                  $is_user = ($d['user_answer'] === $opt);
                  $is_correct = ($d['correct_option'] === $opt);
                  $bg = 'rgba(255,255,255,0.02)';
                  $border = 'var(--border-glass)';
                  if ($is_user && $d['is_correct']) {
                    $bg = 'rgba(16, 185, 129, 0.1)';
                    $border = 'var(--success)';
                  } elseif ($is_user && !$d['is_correct']) {
                    $bg = 'rgba(239, 64, 64, 0.1)';
                    $border = 'var(--danger)';
                  } elseif (!$is_user && $is_correct && !$d['is_correct']) {
                    $bg = 'rgba(16, 185, 129, 0.05)';
                    $border = 'rgba(16, 185, 129, 0.5)';
                  }
                ?>
                  <div style="padding: 12px 16px; border-radius: 12px; border: 1px solid <?php echo $border; ?>; background: <?php echo $bg; ?>; font-size: 13px; color: var(--text-secondary); position: relative;">
                    <span style="font-weight: 700; color: var(--text-primary); margin-right: 8px;"><?php echo strtoupper($opt); ?>.</span>
                    <?php echo $d['option_'.$opt]; ?>
                    <?php if ($is_user): ?>
                      <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 10px; font-weight: 800; background: <?php echo $d['is_correct'] ? 'var(--success)' : 'var(--danger)'; ?>; color: #fff; padding: 2px 6px; border-radius: 4px;">ANDA</span>
                    <?php elseif ($is_correct && !$d['is_correct']): ?>
                      <span style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); font-size: 10px; font-weight: 800; background: var(--success); color: #fff; padding: 2px 6px; border-radius: 4px;">BENAR</span>
                    <?php endif; ?>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

    </div>
  </div>
</main>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
