<?php
$pageTitle = 'Gujarat Police Bharti Mock Tests';
require_once 'includes/header.php';

$totalStudents = $db->query("SELECT (COUNT(*)+1200) AS t FROM users WHERE is_dummy=0 AND id>1")->fetch_assoc()['t'];
$totalQ        = $db->query("SELECT COUNT(*) AS c FROM questions WHERE is_active=1")->fetch_assoc()['c'];
$topUsers      = $db->query("SELECT name,total_score,tests_taken,streak_days,is_dummy FROM users WHERE (is_active=1 OR is_dummy=1) AND id>1 ORDER BY total_score DESC LIMIT 5");

$examDate  = strtotime('2026-08-15');
$daysLeft  = max(0, round(($examDate - time()) / 86400));

$topics = [
  ['icon'=>'🏛️','name'=>'GPSC',              'color'=>'#FF6B1A','bg'=>'#FFF0E8','desc'=>'Class 1/2 Officer'],
  ['icon'=>'🚔','name'=>'Police Rules',       'color'=>'#0D2137','bg'=>'#E8EDF2','desc'=>'Constable / PSI'],
  ['icon'=>'⚖️','name'=>'Legal',             'color'=>'#534AB7','bg'=>'#EEEDFE','desc'=>'IPC Sections'],
  ['icon'=>'📜','name'=>'Constitution',       'color'=>'#854F0B','bg'=>'#FFF3E0','desc'=>'Indian Polity'],
  ['icon'=>'🌍','name'=>'Gujarat GK',         'color'=>'#0F6E56','bg'=>'#E1F5EE','desc'=>'History & Geo'],
  ['icon'=>'📰','name'=>'Current Affairs',    'color'=>'#185FA5','bg'=>'#E6F1FB','desc'=>'2024-25'],
  ['icon'=>'🔬','name'=>'Science',            'color'=>'#A32D2D','bg'=>'#FCEBEB','desc'=>'General Science'],
  ['icon'=>'🧠','name'=>'Reasoning',         'color'=>'#6B21A8','bg'=>'#F3E8FF','desc'=>'Logical Thinking'],
];
?>

<!-- HERO -->
<section style="background:linear-gradient(135deg,var(--navy) 0%,var(--navy-m) 60%,#1A5276 100%);padding:60px 0 50px;position:relative;overflow:hidden">
  <div style="position:absolute;top:-60px;right:-60px;width:350px;height:350px;border-radius:50%;background:rgba(255,107,26,.07)"></div>
  <div style="position:absolute;bottom:-80px;left:-40px;width:220px;height:220px;border-radius:50%;background:rgba(244,162,0,.06)"></div>
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span style="background:var(--saffron);color:#fff;padding:5px 14px;border-radius:20px;font-size:.78rem;font-weight:700;letter-spacing:.5px">🚀 GUJARAT NO.1 EXAM PLATFORM</span>
        <h1 style="font-family:'Baloo 2',sans-serif;font-size:clamp(2rem,5vw,2.8rem);font-weight:800;color:#fff;margin-top:16px;line-height:1.15">
          GPSC, Police Bharti<br><span style="color:var(--saffron)">Mock Test</span> Practice
        </h1>
        <p style="color:rgba(255,255,255,.75);font-size:1.05rem;margin:14px 0 26px;line-height:1.7">Real exam style questions. Instant results. Leaderboard mein apni rank dekho. Gujarat na top students yahan practice karte hain.</p>
        <div class="d-flex flex-wrap gap-3">
          <?php if (!isLoggedIn()): ?>
            <a href="register.php" class="btn btn-saffron btn-lg px-4"><i class="bi bi-rocket-takeoff me-2"></i>Free mein shuru karo</a>
            <a href="quiz.php?demo=1" class="btn btn-outline-light btn-lg px-4"><i class="bi bi-play-circle me-2"></i>Demo try karo</a>
          <?php else: ?>
            <a href="quiz.php" class="btn btn-saffron btn-lg px-4"><i class="bi bi-pencil-square me-2"></i>Practice shuru karo</a>
            <a href="dashboard.php" class="btn btn-outline-light btn-lg px-4"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
          <?php endif; ?>
        </div>
        <div class="d-flex flex-wrap gap-4 mt-4">
          <div><div style="font-family:'Baloo 2',sans-serif;font-size:1.6rem;font-weight:800;color:var(--saffron)"><?= number_format($totalStudents) ?>+</div><div style="color:rgba(255,255,255,.55);font-size:.78rem">Students practicing</div></div>
          <div><div style="font-family:'Baloo 2',sans-serif;font-size:1.6rem;font-weight:800;color:var(--gold)"><?= $totalQ ?>+</div><div style="color:rgba(255,255,255,.55);font-size:.78rem">Questions available</div></div>
          <div><div style="font-family:'Baloo 2',sans-serif;font-size:1.6rem;font-weight:800;color:#7EC8E3">FREE</div><div style="color:rgba(255,255,255,.55);font-size:.78rem">Registration</div></div>
        </div>
      </div>
      <div class="col-lg-5">
        <!-- Countdown -->
        <div class="countdown-box mb-3">
          <div style="font-size:.72rem;opacity:.55;text-transform:uppercase;letter-spacing:1px;margin-bottom:10px">⏰ Gujarat Police Exam Countdown</div>
          <div class="d-flex gap-3 align-items-center">
            <div class="text-center"><div class="cd-num" id="cdD"><?= $daysLeft ?></div><div class="cd-label">Days</div></div>
            <div class="cd-num" style="opacity:.3">:</div>
            <div class="text-center"><div class="cd-num" id="cdH">00</div><div class="cd-label">Hours</div></div>
            <div class="cd-num" style="opacity:.3">:</div>
            <div class="text-center"><div class="cd-num" id="cdM">00</div><div class="cd-label">Mins</div></div>
            <div class="cd-num" style="opacity:.3">:</div>
            <div class="text-center"><div class="cd-num" id="cdS">00</div><div class="cd-label">Secs</div></div>
          </div>
          <div style="margin-top:10px;font-size:.78rem;opacity:.5">"Prepare karo aaj, Bharti crack karo kal."</div>
        </div>
        <!-- Mini leaderboard -->
        <div class="cb-card p-0 overflow-hidden">
          <div style="background:var(--saffron);padding:10px 16px;display:flex;justify-content:space-between;align-items:center">
            <span style="font-family:'Baloo 2',sans-serif;font-weight:700;color:#fff;font-size:.9rem"><i class="bi bi-trophy-fill me-2"></i>Top Students</span>
            <a href="leaderboard.php" style="color:rgba(255,255,255,.8);font-size:.75rem;text-decoration:none">View all →</a>
          </div>
          <?php $r=1; while($u=$topUsers->fetch_assoc()): $mc=['#FFD700','#C0C0C0','#CD7F32']; ?>
          <div style="display:flex;align-items:center;padding:10px 16px;border-bottom:1px solid var(--border);gap:10px">
            <div style="width:26px;height:26px;border-radius:50%;background:<?= $r<=3?$mc[$r-1]:'var(--gray)' ?>;display:flex;align-items:center;justify-content:center;font-size:.7rem;font-weight:800;color:<?= $r<=3?'white':'var(--muted)' ?>;flex-shrink:0"><?= $r ?></div>
            <div style="flex:1;font-weight:600;font-size:.88rem"><?= sanitize($u['name']) ?></div>
            <?php if($u['streak_days']>1): ?><span style="font-size:.72rem;color:var(--saffron)">🔥<?= $u['streak_days'] ?></span><?php endif; ?>
            <div style="font-family:'Baloo 2',sans-serif;font-weight:700;color:var(--saffron);font-size:.9rem"><?= $u['total_score'] ?></div>
          </div>
          <?php $r++; endwhile; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TOPICS -->
<section class="py-5">
  <div class="container">
    <div class="text-center mb-4">
      <h2 class="sec-title">Kaunsa Topic practice karo?</h2>
      <p class="text-muted">Select karo aur abhi shuru karo</p>
    </div>
    <div class="row g-3">
      <?php foreach ($topics as $t): ?>
      <div class="col-6 col-md-3">
        <a href="quiz.php?topic=<?= urlencode($t['name']) ?>" class="text-decoration-none">
          <div class="cb-card p-3 text-center h-100" style="border-left:3px solid <?= $t['color'] ?>">
            <div style="font-size:2rem;margin-bottom:8px"><?= $t['icon'] ?></div>
            <div style="font-family:'Baloo 2',sans-serif;font-weight:700;color:var(--text);font-size:.9rem"><?= $t['name'] ?></div>
            <div style="font-size:.75rem;color:var(--muted);margin-top:3px"><?= $t['desc'] ?></div>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section style="background:var(--navy);padding:50px 0">
  <div class="container">
    <div class="text-center mb-4"><h2 style="font-family:'Baloo 2',sans-serif;font-weight:800;color:#fff">Kaise kaam karta hai?</h2></div>
    <div class="row g-4 text-center">
      <?php foreach([
        ['bi-person-plus','Register karo','Free account banao — 1 minute mein','var(--saffron)'],
        ['bi-pencil-square','Quiz do','Real exam style questions solve karo','var(--gold)'],
        ['bi-bar-chart','Score dekho','Instant result + detailed analysis','#7EC8E3'],
        ['bi-trophy','Rank improve karo','Leaderboard mein top pe aao','#7FE080'],
      ] as $s): ?>
      <div class="col-6 col-md-3">
        <div style="background:rgba(255,255,255,.05);border-radius:12px;padding:24px 16px">
          <div style="width:50px;height:50px;border-radius:50%;background:<?= $s[3] ?>;display:flex;align-items:center;justify-content:center;margin:0 auto 12px">
            <i class="bi <?= $s[0] ?>" style="font-size:1.3rem;color:white"></i>
          </div>
          <div style="font-family:'Baloo 2',sans-serif;font-weight:700;color:#fff;margin-bottom:6px"><?= $s[1] ?></div>
          <div style="font-size:.82rem;color:rgba(255,255,255,.6)"><?= $s[2] ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- UPGRADE CTA -->
<?php if (!$isPaid): ?>
<section class="py-5">
  <div class="container">
    <div class="cb-card p-5 text-center" style="background:linear-gradient(135deg,var(--saffron-l),var(--gold-l));border-color:var(--saffron)">
      <div style="font-size:2.5rem;margin-bottom:12px">🔥</div>
      <h2 class="sec-title">Sirf ₹<?= PRICE_MONTHLY ?>/month mein Unlimited Practice</h2>
      <p class="text-muted mb-4">500+ questions, detailed explanations, leaderboard rank, performance analytics — sab kuch</p>
      <a href="pricing.php" class="btn btn-saffron btn-lg px-5">Abhi Upgrade Karo →</a>
      <div style="font-size:.8rem;color:var(--muted);margin-top:10px">✅ 24hr activation &nbsp;|&nbsp; ✅ UPI payment &nbsp;|&nbsp; ✅ Cancel anytime</div>
    </div>
  </div>
</section>
<?php endif; ?>

<script>
function cd(){
  const d=new Date('2026-08-15T00:00:00'),n=new Date(),diff=d-n;
  if(diff<=0)return;
  document.getElementById('cdD').textContent=Math.floor(diff/86400000);
  document.getElementById('cdH').textContent=String(Math.floor(diff%86400000/3600000)).padStart(2,'0');
  document.getElementById('cdM').textContent=String(Math.floor(diff%3600000/60000)).padStart(2,'0');
  document.getElementById('cdS').textContent=String(Math.floor(diff%60000/1000)).padStart(2,'0');
}
cd(); setInterval(cd,1000);
</script>
<?php require_once 'includes/footer.php'; ?>