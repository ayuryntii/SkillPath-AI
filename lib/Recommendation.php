<?php
class Recommendation {

  public static function getRequirements($career) {
    // Mapping career to skill IDs
    $requirements = [
      'AI Engineer' => [1, 4, 7],
      'Data Scientist' => [1, 2, 7],
      'Full Stack Developer' => [7, 6, 5],
      'Frontend Developer' => [7, 6],
      'Backend Developer' => [7, 6, 5],
      'Web Developer' => [7, 6],
      'Mobile Developer' => [7, 5],
      'Cyber Security' => [3, 6, 5],
      'DevOps Engineer' => [5, 6, 3]
    ];

    return $requirements[$career] ?? [1, 2, 4]; // Default requirements
  }

  public static function generate($user_id, $conn) {
    mysqli_query($conn, "DELETE FROM rekomendasi WHERE user_id=$user_id");

    $profil = mysqli_fetch_assoc(
      mysqli_query($conn, "SELECT * FROM mahasiswa_profile WHERE user_id=$user_id")
    );

    $target_career = $profil['target_karir'] ?? 'Web Developer';
    $required_skills = self::getRequirements($target_career);
    
    // Skills to recommend (required for career + some interest based)
    $skill_ids_str = implode(',', $required_skills);
    
    $query = "
      SELECT s.id, s.nama_skill, s.domain,
      COALESCE(a.skor, 0) AS nilai
      FROM skills s
      LEFT JOIN assessment a ON s.id = a.skill_id AND a.user_id = $user_id
      WHERE s.id IN ($skill_ids_str) OR s.domain = '{$profil['minat']}'
      GROUP BY s.id
      ORDER BY FIELD(s.id, $skill_ids_str) DESC, nilai ASC
    ";

    $result = mysqli_query($conn, $query);

    while($row = mysqli_fetch_assoc($result)){
      $skor_user = (int)$row['nilai'];
      $is_required = in_array($row['id'], $required_skills);
      
      // Calculate Recommendation Score (Higher if required but user score is low)
      if ($is_required) {
        $skor_rekomendasi = 100 - ($skor_user * 0.5); // Required skills get higher importance
      } else {
        $skor_rekomendasi = 70 - ($skor_user * 0.3);
      }

      // Generate Detailed Reason
      if ($is_required) {
        if ($skor_user < 40) {
          $alasan = "Skill <b>{$row['nama_skill']}</b> adalah kompetensi inti untuk menjadi seorang <b>$target_career</b>. Saat ini penguasaan Anda masih di level <b>Basic</b>. Kami memprioritaskan ini untuk segera Anda kembangkan agar memenuhi standar kompetensi.";
        } else if ($skor_user < 75) {
          $alasan = "Anda memiliki pemahaman <b>Intermediate</b> tentang <b>{$row['nama_skill']}</b>. Untuk menjadi <b>$target_career</b> yang kompetitif, asah kemampuan ini ke level expert melalui studi kasus nyata.";
        } else {
          $alasan = "Keahlian Anda di <b>{$row['nama_skill']}</b> sudah berada di level <b>Expert</b>. Sebagai calon <b>$target_career</b>, teruslah eksplorasi teknologi terbaru dalam bidang ini agar tetap unggul.";
        }
      } else {
        $alasan = "Berdasarkan minat Anda di bidang <b>{$row['domain']}</b>, penguasaan <b>{$row['nama_skill']}</b> akan menjadi nilai tambah signifikan bagi profil profesional Anda di masa depan.";
      }

      $alasan = mysqli_real_escape_string($conn, $alasan);

      mysqli_query($conn, "
        INSERT INTO rekomendasi (user_id, skill_id, skor_rekomendasi, alasan)
        VALUES ($user_id, {$row['id']}, $skor_rekomendasi, '$alasan')
      ");
    }
  }
}
