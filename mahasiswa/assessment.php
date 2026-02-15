<?php
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0);
ini_set('session.use_strict_mode', 1);
session_start();
require_once '../lib/auth.php';
require_once '../lib/functions.php';
requireAuth();
require_once '../lib/Recommendation.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $user_id = $_SESSION['user_id'];
  
  $career_map = [
    'ai_engineer' => 'AI Engineer',
    'data_scientist' => 'Data Scientist',
    'fullstack_dev' => 'Full Stack Developer',
    'frontend_dev' => 'Frontend Developer',
    'backend_dev' => 'Backend Developer',
    'mobile_dev' => 'Mobile Developer',
    'devops' => 'DevOps Engineer',
    'cyber' => 'Cyber Security'
  ];

  $target_career = $career_map[$_POST['target_career']] ?? 'Web Developer';
  $domain_map = [
    'AI Engineer' => 'AI', 
    'Data Scientist' => 'Data', 
    'Full Stack Developer' => 'Web',
    'Frontend Developer' => 'Web',
    'Backend Developer' => 'Web',
    'Web Developer' => 'Web',
    'Mobile Developer' => 'Mobile', 
    'Cyber Security' => 'Cyber',
    'DevOps Engineer' => 'DevOps'
  ];
  $minat = $domain_map[$target_career] ?? 'Web';

  mysqli_query($conn, "UPDATE mahasiswa_profile SET target_karir = '$target_career', minat = '$minat' WHERE user_id = $user_id");

  Recommendation::generate($user_id, $conn);
  $_SESSION['assessment_success'] = true;
  header("Location: assessment.php");
  exit;
}

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php';

$skill_categories = [
  ['title' => 'Emerging Tech', 'icon' => '🧠', 'skills' => [1 => 'Artificial Intelligence (AI)', 2 => 'Big Data Analytics', 4 => 'Robotics']],
  ['title' => 'Cyber & Infrastructure', 'icon' => '🛡️', 'skills' => [3 => 'Cybersecurity', 5 => 'Internet of Things (IoT)', 6 => 'Cloud Computing']],
  ['title' => 'Digital Transformation', 'icon' => '🚀', 'skills' => [7 => 'Teknologi Digital Lainnya']]
];

// Fetch current user scores
$user_id = $_SESSION['user_id'];
$scores_res = mysqli_query($conn, "SELECT skill_id, skor FROM assessment WHERE user_id = $user_id");
$user_scores = [];
while ($row = mysqli_fetch_assoc($scores_res)) {
    $user_scores[$row['skill_id']] = $row['skor'];
}

// Calculate total skills and check if all are tested
$total_required_skills = 0;
foreach ($skill_categories as $cat) {
    $total_required_skills += count($cat['skills']);
}
$skills_completed = count($user_scores);
$all_skills_tested = ($skills_completed >= $total_required_skills);
function getLevelLabel($score) {
    if ($score == 0) return ['label' => 'None', 'color' => 'var(--text-muted)'];
    if ($score <= 40) return ['label' => 'Basic', 'color' => '#f59e0b'];
    if ($score <= 75) return ['label' => 'Intermediate', 'color' => '#06b6d4'];
    return ['label' => 'Expert', 'color' => '#10b981'];
}
?>

<main class="main-content">
  <div class="content-wrapper">
    <div class="page-header">
      <h1>Skill Assessment 😛</h1>
      <p>Transformasikan masa depan Anda dengan kurikulum berbasis AI yang dipersonalisasi sepenuhnya.</p>
    </div>

    <!-- Assessment Instructions Banner -->
    <div class="ai-insights-banner" style="margin-bottom: 32px; border-left: 4px solid var(--accent);">
      <div class="ai-icon-large">🎯</div>
      <div class="ai-insights-content">
        <h3 class="ai-insights-title">Petunjuk Assessment</h3>
        <p class="ai-insights-text">
          Jawab pertanyaan berikut berdasarkan tingkat pemahaman Anda (None = Belum Tahu, Expert = Sangat Ahli). 
          Pilih target karir di sidebar kanan sebelum menekan tombol analisis.
        </p>
      </div>
    </div>

    <form method="POST">
      <div class="dashboard-grid">
        
        <!-- Skill Sections -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
          <?php foreach ($skill_categories as $cat): ?>
          <div class="glass-card">
            <h2 class="card-title" style="margin-bottom: 32px;">
              <span style="color: var(--accent);"><?php echo $cat['icon']; ?></span> <?php echo $cat['title']; ?>
            </h2>
            
            <div style="display: flex; flex-direction: column; gap: 20px;">
              <?php foreach ($cat['skills'] as $skill_id => $label): 
                $score = $user_scores[$skill_id] ?? 0;
                $level = getLevelLabel($score);
              ?>
              <div style="display: flex; align-items: center; justify-content: space-between; padding: 16px; background: rgba(255,255,255,0.02); border-radius: 12px; border: 1px solid var(--border-glass);">
                <div style="display: flex; align-items: center; gap: 16px;">
                  <div style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; background: rgba(255,255,255,0.05); border-radius: 10px; font-size: 20px;">
                    🎯
                  </div>
                  <div>
                    <h4 style="font-size: 15px; font-weight: 700; color: var(--text-primary); margin-bottom: 2px;"><?php echo $label; ?></h4>
                    <span style="font-size: 11px; font-weight: 800; color: <?php echo $level['color']; ?>; text-transform: uppercase; letter-spacing: 0.05em;">
                      <?php echo $level['label']; ?> (<?php echo round($score); ?>%)
                    </span>
                  </div>
                </div>
                
                <div style="display: flex; gap: 8px;">
                  <?php if ($score > 0): ?>
                  <a href="test_result.php?skill_id=<?php echo $skill_id; ?>" class="btn btn-outline" style="padding: 10px 16px; font-size: 13px; border-color: var(--primary-light); color: var(--primary-light);">
                    Lihat Hasil
                  </a>
                  <?php endif; ?>
                  <a href="take_test.php?skill_id=<?php echo $skill_id; ?>" class="btn <?php echo $score > 0 ? 'btn-outline' : 'btn-primary'; ?>" style="padding: 10px 20px; font-size: 13px;">
                    <?php echo $score > 0 ? 'Ulang Tes' : 'Ambil Tes'; ?>
                  </a>
                </div>
              </div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- Sticky Sidebar: Target Career & Action -->
        <div style="display: flex; flex-direction: column; gap: 24px;">
          <div class="glass-card" style="position: sticky; top: 100px; border-top: 4px solid var(--primary);">
            <h2 class="card-title" style="margin-bottom: 32px; font-size: 18px;">
              <span style="color: var(--primary);">🎯</span> Finalisasi Profil
            </h2>
            
            <div class="form-input-group" style="margin-bottom: 24px;">
              <label>Target Karir Impian</label>
              <select name="target_career" id="target_career" class="form-select" required onchange="toggleAnalysisButton()">
                <option value="" disabled selected>-- Pilih Karir Anda --</option>
                <option value="ai_engineer">AI Engineer</option>
                <option value="data_scientist">Data Scientist</option>
                <option value="fullstack_dev">Full Stack Developer</option>
                <option value="frontend_dev">Frontend Developer</option>
                <option value="backend_dev">Backend Developer</option>
                <option value="mobile_dev">Mobile Developer</option>
                <option value="devops">DevOps Engineer</option>
                <option value="cyber">Cyber Security</option>
              </select>
            </div>

            <p style="color: var(--text-secondary); font-size: 14px; margin-bottom: 32px; line-height: 1.6; font-weight: 500;">
              Pilih karir yang ingin Anda tuju. AI kami akan menghitung jalur terpendek berdasarkan skor assessment Anda.
            </p>
            
            <?php if (!$all_skills_tested): ?>
            <div style="background: rgba(239, 68, 68, 0.1); border: 1px dashed #ef4444; padding: 16px; border-radius: 12px; margin-bottom: 20px;">
              <p style="color: #ef4444; font-size: 13px; font-weight: 600; margin: 0; display: flex; align-items: flex-start; gap: 8px;">
                <span style="font-size: 16px;">⚠️</span>
                <span>Selesaikan semua <b><?php echo $total_required_skills; ?> tes skill</b> di samping sebelum menjalankan analisis AI. (Selesai: <?php echo $skills_completed; ?>/<?php echo $total_required_skills; ?>)</span>
              </p>
            </div>
            <?php endif; ?>

            <button type="submit" id="analysis-btn" class="btn btn-primary" style="width: 100%; padding: 22px; font-size: 16px; border-radius: 16px; opacity: 0.5; cursor: not-allowed;" disabled>
              <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="margin-right: 12px;"><path d="m12 14 4-4-4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/></svg>
              Jalankan Analisis AI 🚀
            </button>

            <script>
            function toggleAnalysisButton() {
              const select = document.getElementById('target_career');
              const btn = document.getElementById('analysis-btn');
              const allTested = <?php echo $all_skills_tested ? 'true' : 'false'; ?>;
              
              if (select.value && allTested) {
                btn.disabled = false;
                btn.style.opacity = '1';
                btn.style.cursor = 'pointer';
              } else {
                btn.disabled = true;
                btn.style.opacity = '0.5';
                btn.style.cursor = 'not-allowed';
              }
            }
            // Initialize on load
            window.addEventListener('load', toggleAnalysisButton);
            </script>

            <div style="margin-top: 32px; padding: 20px; background: rgba(30, 41, 59, 0.4); border-radius: 16px; border: 1px solid var(--border-glass);">
              <h3 style="font-size: 12px; font-weight: 800; color: var(--primary); margin-bottom: 10px; text-transform: uppercase; letter-spacing: 0.05em;">Engine Status: Ready</h3>
              <p style="font-size: 12px; color: var(--text-muted); line-height: 1.6; margin: 0; font-weight: 500;">
                Dataset kurikulum ITEE 2024 dimuat. Analisis akan memakan waktu kurang dari 1 detik.
              </p>
            </div>
          </div>
        </div>

      </div>
    </form>
  </div>
</main>

<?php if (isset($_SESSION['test_success'])): ?>
<script>
Swal.fire({
  title: 'Tes Selesai!',
  text: '<?php echo $_SESSION['test_success']; unset($_SESSION['test_success']); ?>',
  icon: 'success',
  background: '#0f172a',
  color: '#f8fafc',
  confirmButtonColor: '#4f46e5'
});
</script>
<?php endif; ?>

<?php if (isset($_SESSION['test_error'])): ?>
<script>
Swal.fire({
  title: 'Opps!',
  text: '<?php echo $_SESSION['test_error']; unset($_SESSION['test_error']); ?>',
  icon: 'error',
  background: '#0f172a',
  color: '#f8fafc',
  confirmButtonColor: '#ef4444'
});
</script>
<?php endif; ?>

<?php if (isset($_SESSION['assessment_success'])): unset($_SESSION['assessment_success']); ?>
<script>
Swal.fire({
  title: 'Assessment Berhasil!',
  text: 'Mesin AI telah memetakan kompetensi Anda ke standar industri terbaru.',
  icon: 'success',
  background: '#0f172a',
  color: '#f8fafc',
  confirmButtonColor: '#4f46e5',
  confirmButtonText: 'Lihat Rekomendasi 🚀'
}).then((r) => { if(r.isConfirmed) window.location.href='rekomendasi.php'; });
</script>
<?php endif; ?>

<?php include '../views/'.$THEME.'/lower_block.php'; ?>
<?php include '../views/'.$THEME.'/footer.php'; ?>
