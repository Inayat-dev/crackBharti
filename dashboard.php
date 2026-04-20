<?php
$pageTitle = 'Dashboard';
require_once 'includes/header.php';
if (!isLoggedIn()) redirect('login.php');

$uid      = (int)$_SESSION['user_id'];
$user     = $db->query("SELECT * FROM users WHERE id=$uid")->fetch_assoc();
$attempts = $db->query("SELECT * FROM test_attempts WHERE user_id=$uid ORDER BY created_at DESC LIMIT 6");
$best     = $db->query("SELECT MAX(percentage) AS best, AVG(percentage) AS avg FROM test_attempts WHERE user_id=$uid")->fetch_assoc();
$rankRow  = $db->query("SELECT COUNT(*)+1 AS r FROM users WHERE total_score>{$user['total_score']} AND (is_active=1 OR is_dummy=1)")->fetch_assoc();
$qAnswered= $db->query("SELECT COUNT(*) AS c FROM test_answers ta JOIN test_attempts tp ON ta.attempt_id=tp.id WHERE tp.user_id=$uid")->fetch_assoc()['c'];
$qLeft    = max(0, FREE_QUESTIONS - $qAnswered);

// Topic performance
$topicPerf = $db->query("SELECT topic, COUNT(*) AS cnt, AVG(percentage) AS avg_pct FROM test_attempts WHERE user_id=$uid GROUP BY topic ORDER BY cnt DESC LIMIT 5");

// Referral link
$refLink = SITE_URL.'/register.php?ref='.$user['referral_code'];
?>
<div class="container py-4">

  <!-- Welcome banner -->
  <div class="cb-card p-4 mb-4" style="background:linear-gradient(135deg,var(--navy),var(--navy-m));border:none;color:#fff">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
      <div>
        <div style="font-size:.78rem;opacity:.55;text-transform:uppercase;letter-spacing:1px">Welcome back</div>
        <h3 style="font-family:'Baloo 2',sans-serif;font-weight:800;margin:4px 0 8px"><?= sanitize($user['name']) ?> 👋</h3>
        <?php if ($isPaid): ?>
          <span style="background:var(--gold);color:var(--navy);padding:4px 12px;border-radius:20px;font-size:.78rem;font-weight:800">⭐ PRO MEMBER — Unlimited Access</span>
        <?php else: ?>
          <span style="background:rgba(255,255,255,.15);color:#fff;padding:4px 12px;border-radius:20px;font-size:.78rem">Free Account — <?= $qLeft ?> questions baaki</span>
        <?php endif; ?>
      </div>
      <a href="quiz.php" class="btn btn-saffron px-4 py-2"><i class="bi bi-play-fill me-1"></i>Practice Shuru Karo</a>
    </div>
  </div>

  <!-- Stats -->
  <div class="row g-3 mb-4">
    <?php foreach([
      ['bi-trophy-fill','Rank','#'.$rankRow['r'],'var(--gold)','var(--gold-l)'],
      ['bi-star-fill','Total Score',$user['total_score'],'var(--saffron)','var(--saffron-l)'],
      ['bi-journal-check','Tests Diye',$user['tests_taken'],'var(--green)','var(--green-l)'],
      ['bi-fire','Streak',$user['streak_days'].' days','#FF4500','#FFF0E8'],
    ] as $s): ?>
    <div class="col-6 col-md-3">
      <div class="cb-card p-3 text-center" style="background:<?= $s[4] ?>;border-color:transparent">
        <i class="bi <?= $s[0] ?>" style="color:<?= $s[3] ?>;font-size:1.4rem;display:block;margin-bottom:6px"></i>
        <div style="font-family:'Baloo 2',sans-serif;font-size:1.7rem;font-weight:800;color:<?= $s[3] ?>;line-height:1"><?= $s[2] ?></div>
        <div style="font-size:.75rem;color:var(--muted);margin-top:4px"><?= $s[1] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="row g-4">
    <!-- Recent Tests -->
    <div class="col-md-8">
      <div class="cb-card p-4 mb-4">
        <h5 class="sec-title mb-3" style="font-size:1rem">Recent Tests</h5>
        <?php if ($attempts->num_rows === 0): ?>
          <div class="text-center py-4">
            <div style="font-size:3rem;opacity:.25">📝</div>
            <p class="text-muted mt-2">Abhi tak koi test nahi diya.</p>
            <a href="quiz.php" class="btn btn-saffron">Pehla test do →</a>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover" style="font-size:.88rem">
              <thead><tr style="color:var(--muted);font-size:.75rem;text-transform:uppercase;letter-spacing:.5px">
                <th class="border-0">Topic</th><th class="border-0">Score</th><th class="border-0">%</th><th class="border-0">Time</th><th class="border-0">Kab</th>
              </tr></thead>
              <tbody>
              <?php while ($a = $attempts->fetch_assoc()):
                $pct   = $a['percentage'];
                $color = $pct>=80?'var(--green)':($pct>=60?'#B87800':'var(--red)');
                $mins  = floor($a['time_taken']/60); $secs = $a['time_taken']%60;
              ?>
              <tr>
                <td style="font-weight:600"><?= sanitize($a['topic']) ?></td>
                <td><?= $a['score'] ?>/<?= $a['total_questions'] ?></td>
                <td><span style="color:<?= $color ?>;font-weight:700"><?= round($pct) ?>%</span></td>
                <td style="color:var(--muted)"><?= $mins ?>m <?= $secs ?>s</td>
                <td style="color:var(--muted)"><?= timeAgo($a['created_at']) ?></td>
              </tr>
              <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <!-- Topic Performance -->
      <?php if ($topicPerf->num_rows > 0): ?>
      <div class="cb-card p-4">
        <h5 class="sec-title mb-3" style="font-size:1rem">Topic-wise Performance</h5>
        <?php while ($t = $topicPerf->fetch_assoc()):
          $tp = round($t['avg_pct']);
          $tc = $tp>=80?'var(--green)':($tp>=60?'#B87800':'var(--red)');
        ?>
        <div class="d-flex align-items-center gap-3 mb-3">
          <div style="min-width:130px;font-size:.85rem;font-weight:600"><?= sanitize($t['topic']) ?></div>
          <div class="flex-grow-1" style="background:var(--border);border-radius:10px;height:8px">
            <div style="width:<?= $tp ?>%;background:<?= $tc ?>;height:8px;border-radius:10px;transition:width .6s"></div>
          </div>
          <div style="min-width:40px;font-weight:700;color:<?= $tc ?>;font-size:.85rem"><?= $tp ?>%</div>
        </div>
        <?php endwhile; ?>
      </div>
      <?php endif; ?>
    </div>

    <!-- Right sidebar -->
    <div class="col-md-4">
      <!-- Quick topics -->
      <div class="cb-card p-4 mb-3">
        <h5 class="sec-title mb-3" style="font-size:1rem">Quick Practice</h5>
        <div class="d-flex flex-column gap-2">
          <?php foreach(['Gujarat GK','Police Rules','Legal','Constitution','Current Affairs','Reasoning'] as $qt): ?>
          <a href="quiz.php?topic=<?= urlencode($qt) ?>" style="display:flex;align-items:center;justify-content:space-between;padding:10px 12px;background:var(--gray);border-radius:var(--radius-sm);text-decoration:none;color:var(--text);font-size:.88rem;font-weight:600;transition:all .15s" onmouseover="this.style.background='var(--saffron-l)'" onmouseout="this.style.background='var(--gray)'">
            <span><?= $qt ?></span>
            <i class="bi bi-arrow-right" style="color:var(--saffron)"></i>
          </a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Referral card -->
      <div class="cb-card p-4 mb-3" style="background:var(--green-l);border-color:#b7e4c7">
        <div style="font-size:.78rem;font-weight:700;color:var(--green);text-transform:uppercase;margin-bottom:6px">🎁 Refer a Friend</div>
        <div style="font-size:.82rem;color:var(--green);margin-bottom:10px;line-height:1.5">Apne dost ko refer karo — dono ko <?= TRIAL_DAYS ?> din FREE access milega!</div>
        <div style="font-size:.75rem;background:#fff;border:1px solid #b7e4c7;border-radius:6px;padding:7px 10px;font-family:monospace;margin-bottom:8px;word-break:break-all"><?= $refLink ?></div>
        <button class="btn btn-sm w-100" style="background:var(--green);color:#fff;border-radius:6px" onclick="copyRef()"><i class="bi bi-clipboard me-1"></i>Link Copy Karo</button>
      </div>

      <!-- Upgrade card -->
      <?php if (!$isPaid): ?>
      <div class="p-4" style="background:linear-gradient(135deg,var(--saffron),var(--saffron-d));border-radius:var(--radius);color:#fff">
        <div style="font-size:1.5rem;margin-bottom:8px">🔥</div>
        <div style="font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.1rem;margin-bottom:6px">PRO Member bano</div>
        <div style="font-size:.8rem;opacity:.9;margin-bottom:12px;line-height:1.6">500+ questions • Analytics • Unlimited tests</div>
        <div style="font-size:1.4rem;font-weight:800;margin-bottom:12px">₹<?= PRICE_MONTHLY ?><span style="font-size:.8rem;font-weight:400">/month</span></div>
        <a href="pricing.php" style="display:block;background:#fff;color:var(--saffron);text-align:center;padding:10px;border-radius:8px;font-weight:700;text-decoration:none;font-family:'Baloo 2',sans-serif">Upgrade Karo →</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
function copyRef(){
  navigator.clipboard.writeText('<?= addslashes($refLink) ?>').then(()=>showToast('Referral link copy ho gayi! 📋','success'));
}
</script>
<?php require_once 'includes/footer.php'; ?>