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

// Fetch Profile
$profile_res = mysqli_query($conn, "SELECT target_karir, minat FROM mahasiswa_profile WHERE user_id = $user_id");
$profile = mysqli_fetch_assoc($profile_res);
$target_career = $profile['target_karir'] ?? 'Web Developer';

// Fetch Recommendations with scores
$query = "
  SELECT r.skor_rekomendasi, s.id, s.nama_skill, s.domain,
  COALESCE(a.skor, 0) AS user_score
  FROM rekomendasi r
  JOIN skills s ON r.skill_id = s.id
  LEFT JOIN assessment a ON s.id = a.skill_id AND a.user_id = $user_id
  WHERE r.user_id = $user_id
";
$res = mysqli_query($conn, $query);
$skills_data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $skills_data[] = $row;
}

// Phase Mapping
$phase_config = [
    'foundation' => [1, 2, 4, 8, 12],
    'core' => [3, 5, 6, 10, 11],
    'advanced' => [7, 9]
];

// Calculate Progress
$required_ids = Recommendation::getRequirements($target_career);
$total_score = 0;
$count_required = 0;
foreach ($skills_data as $s) {
    if (in_array($s['id'], $required_ids)) {
        $total_score += $s['user_score'];
        $count_required++;
    }
}
$overall_progress = ($count_required > 0) ? round($total_score / $count_required) : 0;

// Filter skills into phases
$phases = ['foundation' => [], 'core' => [], 'advanced' => []];
foreach ($skills_data as $s) {
    foreach ($phase_config as $phase_key => $ids) {
        if (in_array($s['id'], $ids)) {
            $phases[$phase_key][] = $s;
            break;
        }
    }
}

include '../views/'.$THEME.'/header.php';
include '../views/'.$THEME.'/sidebar.php';
include '../views/'.$THEME.'/topnav.php';
?>

<main class="main-content">
  <div class="content-wrapper">
    
    <div class="page-header">
      <h1>Learning Path</h1>
      <p>Jalur pembelajaran yang dipersonalisasi untuk mencapai target karir Anda.</p>
    </div>

    <!-- Overall Progress -->
    <div class="glass-card" style="margin-bottom: 32px; border-left: 4px solid var(--accent);">
      <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <div>
          <h2 class="card-title" style="margin-bottom: 4px;">🎯 My Target: <?php echo $target_career; ?></h2>
          <p style="color: var(--text-muted); font-size: 14px;">Overall completion progress towards career goal</p>
        </div>
        <div style="text-align: right;">
          <div style="font-size: 32px; font-weight: 800; color: var(--accent); line-height: 1;"><?php echo $overall_progress; ?>%</div>
          <span style="font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Completed</span>
        </div>
      </div>
      <div style="height: 12px; background: rgba(255,255,255,0.05); border-radius: 100px; overflow: hidden;">
        <div style="width: <?php echo $overall_progress; ?>%; height: 100%; background: linear-gradient(90deg, var(--primary), var(--accent)); border-radius: inherit; box-shadow: 0 0 20px var(--accent-glow);"></div>
      </div>
    </div>

    <!-- Learning Phases -->
    <div class="stats-grid-enhanced" style="grid-template-columns: repeat(3, 1fr); margin-bottom: 32px;">
      
      <!-- Phase 1: Foundation -->
      <?php
      $f_total = 0; $f_count = count($phases['foundation']);
      foreach ($phases['foundation'] as $s) $f_total += $s['user_score'];
      $f_progress = $f_count > 0 ? round($f_total / $f_count) : 0;
      ?>
      <div class="stat-card glass-card">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
          <div style="width: 40px; height: 40px; background: rgba(34, 197, 94, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--success);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          </div>
          <div>
            <div style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Phase 01</div>
            <div style="font-size: 16px; font-weight: 700;">Foundation</div>
          </div>
        </div>
        <div class="stat-progress" style="margin-bottom: 16px;">
          <div class="progress-bar-mini" style="width: <?php echo $f_progress; ?>%; background: var(--success);"></div>
        </div>
        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
          <?php foreach ($phases['foundation'] as $s): ?>
          <li style="font-size: 13px; color: var(--text-secondary); display: flex; align-items: center; gap: 8px;">
            <span style="color: <?php echo $s['user_score'] >= 75 ? 'var(--success)' : ($s['user_score'] >= 40 ? 'var(--warning)' : 'rgba(255,255,255,0.1)'); ?>;">●</span> 
            <?php echo $s['nama_skill']; ?>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Phase 2: Core Competency -->
      <?php
      $c_total = 0; $c_count = count($phases['core']);
      foreach ($phases['core'] as $s) $c_total += $s['user_score'];
      $c_progress = $c_count > 0 ? round($c_total / $c_count) : 0;
      ?>
      <div class="stat-card glass-card" style="border-color: var(--primary-light);">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
          <div style="width: 40px; height: 40px; background: rgba(99, 102, 241, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--primary-light);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
          </div>
          <div>
            <div style="font-size: 11px; font-weight: 700; color: var(--primary-light); text-transform: uppercase;">Phase 02</div>
            <div style="font-size: 16px; font-weight: 700;">Core Competence</div>
          </div>
        </div>
        <div class="stat-progress" style="margin-bottom: 16px;">
          <div class="progress-bar-mini" style="width: <?php echo $c_progress; ?>%;"></div>
        </div>
        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
          <?php foreach ($phases['core'] as $s): ?>
          <li style="font-size: 13px; color: var(--text-secondary); display: flex; align-items: center; gap: 8px;">
            <span style="color: <?php echo $s['user_score'] >= 75 ? 'var(--success)' : ($s['user_score'] >= 40 ? 'var(--warning)' : 'rgba(255,255,255,0.1)'); ?>;">●</span> 
            <?php echo $s['nama_skill']; ?>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <!-- Phase 3: Specialization -->
      <?php
      $s_total = 0; $s_count = count($phases['advanced']);
      foreach ($phases['advanced'] as $s) $s_total += $s['user_score'];
      $s_progress = $s_count > 0 ? round($s_total / $s_count) : 0;
      ?>
      <div class="stat-card glass-card">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
          <div style="width: 40px; height: 40px; background: rgba(255, 255, 255, 0.05); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: var(--text-muted);">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </div>
          <div>
            <div style="font-size: 11px; font-weight: 700; color: var(--text-muted); text-transform: uppercase;">Phase 03</div>
            <div style="font-size: 16px; font-weight: 700;">Specialization</div>
          </div>
        </div>
        <div class="stat-progress" style="margin-bottom: 16px;">
          <div class="progress-bar-mini" style="width: <?php echo $s_progress; ?>%; background: rgba(255,255,255,0.1);"></div>
        </div>
        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px;">
          <?php foreach ($phases['advanced'] as $s): ?>
          <li style="font-size: 13px; color: var(--text-secondary); display: flex; align-items: center; gap: 8px;">
            <span style="color: <?php echo $s['user_score'] >= 75 ? 'var(--success)' : ($s['user_score'] >= 40 ? 'var(--warning)' : 'rgba(255,255,255,0.1)'); ?>;">●</span> 
            <?php echo $s['nama_skill']; ?>
          </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>

    <!-- Recommended Courses (Static for now, but linked to highest gap) -->
    <div class="glass-card" style="margin-bottom: 32px;">
      <h2 class="card-title" style="margin-bottom: 24px;">📚 Recommended Skill Improvements</h2>
      <div style="overflow-x: auto;">
        <table class="table" style="width: 100%; border-collapse: collapse;">
          <thead>
            <tr style="text-align: left; background: rgba(255,255,255,0.03);">
              <th style="padding: 16px;">Skill Name</th>
              <th style="padding: 16px;">Domain</th>
              <th style="padding: 16px;">Current Score</th>
              <th style="padding: 16px;">Level</th>
              <th style="padding: 16px;">Priority</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            // Sort by gap (User score ASC) and required status
            usort($skills_data, function($a, $b) use ($required_ids) {
                $a_req = in_array($a['id'], $required_ids) ? 1 : 0;
                $b_req = in_array($b['id'], $required_ids) ? 1 : 0;
                if ($a_req != $b_req) return $b_req - $a_req;
                return $a['user_score'] - $b['user_score'];
            });
            
            $i = 0;
            foreach ($skills_data as $s): 
                if ($i++ >= 5) break; // Top 5 improvements
                $lvl = $s['user_score'] >= 80 ? 'Expert' : ($s['user_score'] >= 60 ? 'Advanced' : ($s['user_score'] >= 40 ? 'Intermediate' : 'Beginner'));
                $is_req = in_array($s['id'], $required_ids);
                $priority = $is_req && $s['user_score'] < 60 ? 'HIGH' : ($is_req ? 'MEDIUM' : 'LOW');
            ?>
            <tr style="border-bottom: 1px solid var(--border-glass);">
              <td style="padding: 16px; font-weight: 600;"><?php echo $s['nama_skill']; ?></td>
              <td style="padding: 16px;"><?php echo $s['domain']; ?></td>
              <td style="padding: 16px;"><?php echo $s['user_score']; ?>%</td>
              <td style="padding: 16px;"><span class="badge" style="background: rgba(245, 158, 11, 0.1); color: var(--warning);"><?php echo strtoupper($lvl); ?></span></td>
              <td style="padding: 16px;"><span class="badge <?php echo $priority == 'HIGH' ? 'badge-success' : ($priority == 'MEDIUM' ? 'badge-primary' : ''); ?>" style="<?php echo $priority == 'LOW' ? 'background: rgba(255,255,255,0.05); color: var(--text-muted);' : ''; ?>"><?php echo $priority; ?></span></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- AI Banner -->
    <?php
    $top_skill = $skills_data[0] ?? null;
    ?>
    <div class="ai-insights-banner">
      <div class="ai-icon-large">💡</div>
      <div class="ai-insights-content">
        <h3 class="ai-insights-title">AI Quick Recommendation</h3>
        <p class="ai-insights-text">
          <?php if ($top_skill): ?>
          Berdasarkan target karir Anda sebagai **<?php echo $target_career; ?>**, prioritas utama Anda adalah meningkatkan skill **<?php echo $top_skill['nama_skill']; ?>**. 
          Selesaikan Phase 01 untuk membangun fondasi yang kuat sebelum beralih ke core competencies.
          <?php else: ?>
          Selesaikan assessment terlebih dahulu untuk mendapatkan rekomendasi jalur pembelajaran yang tepat.
          <?php endif; ?>
        </p>
      </div>
    </div>

  </div>
</main>

<?php include '../views/'.$THEME.'/footer.php'; ?>
