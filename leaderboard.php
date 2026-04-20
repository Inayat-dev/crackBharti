<?php
$pageTitle = 'Leaderboard';
require_once 'includes/header.php';

$users = $db->query("SELECT name,total_score,tests_taken,streak_days,is_dummy FROM users WHERE (is_active=1 OR is_dummy=1) AND id>1 ORDER BY total_score DESC LIMIT 25");
$all   = $users->fetch_all(MYSQLI_ASSOC);

$myRank=null; $myScore=0;
if (isLoggedIn()) {
    $uid    = (int)$_SESSION['user_id'];
    $me     = $db->query("SELECT total_score FROM users WHERE id=$uid")->fetch_assoc();
    $myScore= $me['total_score'];
    $myRank = $db->query("SELECT COUNT(*)+1 AS r FROM users WHERE total_score>$myScore AND (is_active=1 OR is_dummy=1)")->fetch_assoc()['r'];
}
$total = $db->query("SELECT (COUNT(*)+1200) AS t FROM users WHERE is_dummy=0 AND id>1")->fetch_assoc()['t'];
?>
<div class="container py-4">

  <div style="background:linear-gradient(135deg,var(--navy),#1A5276);border-radius:var(--radius);padding:30px;margin-bottom:24px;color:#fff;position:relative;overflow:hidden">
    <div style="position:absolute;right:-30px;top:-30px;font-size:8rem;opacity:.05">🏆</div>
    <h2 style="font-family:'Baloo 2',sans-serif;font-weight:800;margin-bottom:6px"><i class="bi bi-trophy-fill me-2" style="color:var(--gold)"></i>Leaderboard</h2>
    <p style="opacity:.65;margin:0"><?= number_format($total) ?>+ students Gujarat exams ke liye practice kar rahe hain</p>
    <?php if ($myRank): ?>
    <div style="margin-top:16px;background:rgba(255,255,255,.1);border-radius:8px;padding:10px 16px;display:inline-flex;align-items:center;gap:12px">
      <span style="font-size:.8rem;opacity:.65">Teri rank:</span>
      <span style="font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.3rem;color:var(--gold)">#<?= $myRank ?></span>
      <span style="font-size:.8rem;opacity:.65">Score: <?= $myScore ?></span>
    </div>
    <?php endif; ?>
  </div>

  <!-- Podium top 3 -->
  <?php if (count($all) >= 3): ?>
  <div class="row g-3 mb-4 justify-content-center">
    <div class="col-4 col-md-3 d-flex align-items-end">
      <div class="cb-card p-3 text-center w-100" style="border-color:#C0C0C0;background:#F8F8F8">
        <div style="font-size:2rem">🥈</div>
        <div style="font-weight:700;font-size:.88rem"><?= sanitize($all[1]['name']) ?></div>
        <div style="font-family:'Baloo 2',sans-serif;font-size:1.3rem;font-weight:800;color:#808080"><?= $all[1]['total_score'] ?></div>
        <div style="font-size:.72rem;color:var(--muted)"><?= $all[1]['tests_taken'] ?> tests</div>
      </div>
    </div>
    <div class="col-4 col-md-3">
      <div class="cb-card p-4 text-center w-100" style="border-color:var(--gold);background:var(--gold-l);box-shadow:0 4px 20px rgba(244,162,0,.25)">
        <div style="font-size:2.5rem">🏆</div>
        <div style="font-weight:700;font-size:.95rem"><?= sanitize($all[0]['name']) ?></div>
        <div style="font-family:'Baloo 2',sans-serif;font-size:1.6rem;font-weight:800;color:var(--gold)"><?= $all[0]['total_score'] ?></div>
        <div style="font-size:.72rem;color:var(--muted)"><?= $all[0]['tests_taken'] ?> tests</div>
        <?php if($all[0]['streak_days']>1): ?><div style="font-size:.75rem;color:var(--saffron)">🔥 <?= $all[0]['streak_days'] ?> day streak</div><?php endif; ?>
      </div>
    </div>
    <div class="col-4 col-md-3 d-flex align-items-end">
      <div class="cb-card p-3 text-center w-100" style="border-color:#CD7F32;background:#FDF5EE">
        <div style="font-size:2rem">🥉</div>
        <div style="font-weight:700;font-size:.88rem"><?= sanitize($all[2]['name']) ?></div>
        <div style="font-family:'Baloo 2',sans-serif;font-size:1.3rem;font-weight:800;color:#CD7F32"><?= $all[2]['total_score'] ?></div>
        <div style="font-size:.72rem;color:var(--muted)"><?= $all[2]['tests_taken'] ?> tests</div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Full table -->
  <div class="cb-card overflow-hidden">
    <div style="padding:12px 20px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
      <span style="font-family:'Baloo 2',sans-serif;font-weight:700">Full Rankings</span>
      <span style="font-size:.78rem;color:var(--muted)">Top <?= count($all) ?> students</span>
    </div>
    <?php foreach ($all as $i => $u):
      $rank=$i+1;
      $mc=['#FFD700','#C0C0C0','#CD7F32'];
      $isMe = isLoggedIn() && !$u['is_dummy'] && $myScore == $u['total_score'];
    ?>
    <div style="display:flex;align-items:center;padding:12px 20px;border-bottom:1px solid var(--border);gap:12px;<?= $isMe ? 'background:var(--saffron-l);' : ($i%2==0?'background:var(--gray)':'') ?>">
      <div style="min-width:36px">
        <?php if($rank<=3): ?>
          <div style="width:30px;height:30px;border-radius:50%;background:<?= $mc[$rank-1] ?>;display:flex;align-items:center;justify-content:center;font-weight:800;color:#fff;font-size:.8rem"><?= $rank ?></div>
        <?php else: ?>
          <div style="width:30px;text-align:center;font-family:'Baloo 2',sans-serif;font-weight:700;color:var(--muted);font-size:.9rem">#<?= $rank ?></div>
        <?php endif; ?>
      </div>
      <div style="width:36px;height:36px;border-radius:50%;background:<?= $u['is_dummy']?'#E0E0E0':'var(--saffron-l)' ?>;display:flex;align-items:center;justify-content:center;font-weight:800;font-size:.9rem;color:<?= $u['is_dummy']?'#999':'var(--saffron)' ?>;flex-shrink:0"><?= strtoupper(substr($u['name'],0,1)) ?></div>
      <div style="flex:1">
        <div style="font-weight:700;font-size:.9rem"><?= sanitize($u['name']) ?><?= $isMe?' <span style="font-size:.72rem;color:var(--saffron)">(Tum)</span>':'' ?></div>
        <div style="font-size:.72rem;color:var(--muted)"><?= $u['tests_taken'] ?> tests<?= $u['streak_days']>1?' · 🔥'.$u['streak_days'].' day streak':'' ?></div>
      </div>
      <div style="font-family:'Baloo 2',sans-serif;font-size:1.2rem;font-weight:800;color:var(--saffron)"><?= $u['total_score'] ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if (!isLoggedIn()): ?>
  <div class="text-center mt-4 p-4 cb-card">
    <h5 class="sec-title">Leaderboard mein apni jagah banao!</h5>
    <p class="text-muted mb-3">Free register karo aur practice shuru karo</p>
    <a href="register.php" class="btn btn-saffron px-5">Free mein shuru karo →</a>
  </div>
  <?php endif; ?>
</div>
<?php require_once 'includes/footer.php'; ?>