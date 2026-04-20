<?php
$pageTitle = 'Practice Quiz';
require_once 'includes/header.php';

$topic   = sanitize($_GET['topic'] ?? '');
$isDemo  = isset($_GET['demo']);

// Free user question limit
$questionsAllowed = PHP_INT_MAX;
if (isLoggedIn() && !$isPaid) {
    $uid    = (int)$_SESSION['user_id'];
    $taken  = $db->query("SELECT COUNT(*) AS c FROM test_answers ta JOIN test_attempts tp ON ta.attempt_id=tp.id WHERE tp.user_id=$uid")->fetch_assoc()['c'];
    $questionsAllowed = max(0, FREE_QUESTIONS - $taken);
}

// Redirect if no questions left
if (!$isDemo && isLoggedIn() && !$isPaid && $questionsAllowed <= 0) {
    $_SESSION['flash'] = ['msg'=>'Free questions khatam! Unlimited ke liye upgrade karo.','type'=>'warning'];
    redirect('pricing.php');
}

$topicSQL = $topic ? "AND topic='".$db->real_escape_string($topic)."'" : '';
$limit    = $isDemo || !isLoggedIn() ? 5 : ($isPaid ? 100 : min($questionsAllowed, 10));

$res   = $db->query("SELECT * FROM questions WHERE is_active=1 $topicSQL ORDER BY RAND() LIMIT $limit");
$qList = $res->fetch_all(MYSQLI_ASSOC);

// Fallback if topic has no questions
if (empty($qList)) {
    $res   = $db->query("SELECT * FROM questions WHERE is_active=1 ORDER BY RAND() LIMIT $limit");
    $qList = $res->fetch_all(MYSQLI_ASSOC);
    $topic = '';
}
$totalQ = count($qList);

// Get all unique topics for topic selector
$topicsRes = $db->query("SELECT DISTINCT topic FROM questions WHERE is_active=1 ORDER BY topic");
$allTopics = $topicsRes->fetch_all(MYSQLI_ASSOC);
?>

<div class="container-fluid px-0">

<!-- TOP EXAM BAR -->
<div style="background:var(--navy);padding:10px 0;border-bottom:1px solid rgba(255,255,255,.1)">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="d-flex align-items-center gap-3">
      <span style="color:rgba(255,255,255,.6);font-size:.82rem"><i class="bi bi-journal-check me-1"></i><?= $topic ?: 'Mixed Practice' ?></span>
      <span style="color:var(--saffron);font-size:.82rem;font-family:'Baloo 2',sans-serif;font-weight:700" id="qCounter">Q 1 / <?= $totalQ ?></span>
    </div>
    <div class="d-flex align-items-center gap-3">
      <!-- Timer -->
      <div style="background:rgba(255,255,255,.08);border-radius:8px;padding:5px 14px;display:flex;align-items:center;gap:6px">
        <i class="bi bi-stopwatch" style="color:var(--gold)"></i>
        <span style="font-family:'Baloo 2',sans-serif;font-weight:700;color:#fff;font-size:1rem" id="timerDisplay">00:00</span>
      </div>
      <!-- Score live -->
      <div style="background:rgba(255,255,255,.08);border-radius:8px;padding:5px 14px;display:flex;align-items:center;gap:6px">
        <i class="bi bi-star-fill" style="color:var(--gold)"></i>
        <span style="font-family:'Baloo 2',sans-serif;font-weight:700;color:var(--gold);font-size:1rem" id="liveScore">0</span>
      </div>
    </div>
  </div>
</div>

<!-- PROGRESS BAR -->
<div style="background:var(--border);height:5px">
  <div id="progressBar" style="height:5px;background:linear-gradient(90deg,var(--saffron),var(--gold));width:0%;transition:width .5s ease"></div>
</div>

<!-- QUESTION GRID: left panel + right panel on desktop -->
<div class="container py-4">

  <?php if ($isDemo || !isLoggedIn()): ?>
  <div class="alert border-0 mb-4" style="background:var(--saffron-l);border-left:4px solid var(--saffron)!important;border-radius:var(--radius)">
    <i class="bi bi-info-circle me-2" style="color:var(--saffron)"></i>
    <strong>Demo Mode</strong> — <?= $totalQ ?> sample questions.
    <a href="register.php" style="color:var(--saffron);font-weight:700">Free register karo for full access →</a>
  </div>
  <?php elseif (isLoggedIn() && !$isPaid): ?>
  <div class="alert border-0 mb-4" style="background:var(--gold-l);border-left:4px solid var(--gold)!important;border-radius:var(--radius)">
    <i class="bi bi-star-fill me-2" style="color:var(--gold)"></i>
    <strong>Free Account</strong> — <?= $questionsAllowed ?> questions baaki.
    <a href="pricing.php" style="color:#B87800;font-weight:700">₹<?= PRICE_MONTHLY ?>/month mein unlimited upgrade →</a>
  </div>
  <?php endif; ?>

  <div class="row g-4">

    <!-- LEFT: Question area -->
    <div class="col-lg-8">
      <div id="quizArea">
        <?php foreach ($qList as $i => $q): ?>
        <div class="question-slide <?= $i > 0 ? 'd-none' : '' ?>" id="q<?= $i ?>">
          <div class="cb-card p-4">

            <!-- Question header -->
            <div class="d-flex gap-3 mb-4">
              <div class="q-num-badge"><?= $i+1 ?></div>
              <div class="flex-grow-1">
                <div class="d-flex gap-2 mb-2">
                  <span class="topic-badge"><?= sanitize($q['topic']) ?></span>
                  <span class="diff-<?= $q['difficulty'] ?>" style="border-radius:20px;padding:3px 10px;font-size:.72rem;font-weight:600"><?= ucfirst($q['difficulty']) ?></span>
                </div>
                <p style="font-size:1.05rem;font-weight:600;color:var(--text);line-height:1.65;margin:0"><?= nl2br(sanitize($q['question'])) ?></p>
              </div>
            </div>

            <!-- Options -->
            <div id="opts<?= $i ?>">
              <?php
              $letters = ['A','B','C','D'];
              $opts    = [$q['option_a'],$q['option_b'],$q['option_c'],$q['option_d']];
              foreach ($opts as $oi => $opt):
                $letter = $letters[$oi];
              ?>
              <button class="opt-btn"
                data-qi="<?= $i ?>"
                data-ans="<?= $letter ?>"
                data-correct="<?= $q['correct_answer'] ?>"
                data-qid="<?= $q['id'] ?>"
                onclick="selectAnswer(this)">
                <span class="opt-letter"><?= $letter ?></span>
                <span><?= sanitize($opt) ?></span>
              </button>
              <?php endforeach; ?>
            </div>

            <!-- Explanation (hidden until answered) -->
            <div id="exp<?= $i ?>" class="exp-box d-none">
              <div style="font-size:.75rem;font-weight:700;color:var(--green);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">
                <i class="bi bi-lightbulb-fill me-1"></i>Explanation
              </div>
              <div style="font-size:.88rem;color:var(--text);line-height:1.6"><?= sanitize($q['explanation']) ?></div>
            </div>

          </div>

          <!-- Nav buttons -->
          <div class="d-flex justify-content-between mt-3">
            <?php if ($i > 0): ?>
              <button class="btn btn-outline-secondary px-4" onclick="goTo(<?= $i-1 ?>)"><i class="bi bi-arrow-left me-1"></i>Pichla</button>
            <?php else: ?>
              <div></div>
            <?php endif; ?>

            <?php if ($i < $totalQ - 1): ?>
              <button class="btn btn-saffron px-4" id="nxt<?= $i ?>" onclick="goTo(<?= $i+1 ?>)" disabled>
                Agla <i class="bi bi-arrow-right ms-1"></i>
              </button>
            <?php else: ?>
              <button class="btn btn-navy px-5" id="nxt<?= $i ?>" onclick="submitQuiz()" disabled>
                <i class="bi bi-check-circle me-2"></i>Submit Karo
              </button>
            <?php endif; ?>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- RESULT AREA (hidden) -->
      <div id="resultArea" class="d-none">
        <div class="cb-card p-5 text-center">
          <div id="resEmoji" style="font-size:4rem;margin-bottom:12px">🎯</div>
          <h2 class="sec-title" id="resTitle">Quiz Complete!</h2>
          <div id="resScore" style="font-family:'Baloo 2',sans-serif;font-size:3.5rem;font-weight:800;color:var(--saffron);line-height:1;margin:16px 0">0/0</div>
          <div id="resMsg" class="text-muted mb-4" style="font-size:1rem"></div>

          <!-- Stats row -->
          <div class="row g-3 justify-content-center mb-4">
            <div class="col-4">
              <div class="cb-card p-3" style="background:var(--green-l)">
                <div class="baloo fw-800" style="font-size:1.8rem;color:var(--green)" id="resCorrect">0</div>
                <div style="font-size:.75rem;color:var(--green)">✅ Sahi</div>
              </div>
            </div>
            <div class="col-4">
              <div class="cb-card p-3" style="background:var(--red-l)">
                <div class="baloo fw-800" style="font-size:1.8rem;color:var(--red)" id="resWrong">0</div>
                <div style="font-size:.75rem;color:var(--red)">❌ Galat</div>
              </div>
            </div>
            <div class="col-4">
              <div class="cb-card p-3" style="background:var(--gold-l)">
                <div class="baloo fw-800" style="font-size:1.8rem;color:#B87800" id="resTime">0:00</div>
                <div style="font-size:.75rem;color:#B87800">⏱ Time</div>
              </div>
            </div>
          </div>

          <!-- Rank reveal -->
          <div id="rankReveal" class="mb-4 p-3" style="background:linear-gradient(135deg,var(--navy),var(--navy-m));border-radius:var(--radius);color:#fff;display:none">
            <div style="font-size:.78rem;opacity:.6;text-transform:uppercase;letter-spacing:1px">Tumhari Rank</div>
            <div class="baloo fw-800" style="font-size:2rem;color:var(--gold)" id="rankNum">#--</div>
            <div style="font-size:.82rem;opacity:.7" id="rankMsg">Practice karo aur rank badhao!</div>
          </div>

          <div class="d-flex gap-3 justify-content-center flex-wrap">
            <a href="quiz.php<?= $topic ? '?topic='.urlencode($topic) : '' ?>" class="btn btn-saffron px-4"><i class="bi bi-arrow-clockwise me-1"></i>Dobara Khelo</a>
            <a href="leaderboard.php" class="btn btn-navy px-4"><i class="bi bi-trophy me-1"></i>Leaderboard</a>
            <?php if (!$isPaid && isLoggedIn()): ?>
            <a href="pricing.php" class="btn btn-outline-saffron px-4"><i class="bi bi-star me-1"></i>Unlimited Upgrade</a>
            <?php endif; ?>
          </div>

          <!-- Share -->
          <div class="mt-4 p-3" style="background:var(--gray);border-radius:var(--radius-sm)">
            <div style="font-size:.8rem;color:var(--muted);margin-bottom:8px">Dosto ko share karo — CrackBharti ke baare mein batao!</div>
            <button class="btn btn-sm" style="background:#25D366;color:#fff;border-radius:20px" onclick="shareWA()"><i class="bi bi-whatsapp me-1"></i>WhatsApp pe Share</button>
          </div>
        </div>

        <!-- Question Review -->
        <div class="cb-card p-4 mt-4">
          <h5 class="sec-title mb-3" style="font-size:1rem">📋 Question Review</h5>
          <div id="reviewArea"></div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Sidebar -->
    <div class="col-lg-4">

      <!-- Question navigator -->
      <div class="cb-card p-3 mb-3" id="qNavCard">
        <div style="font-size:.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Question Navigator</div>
        <div class="d-flex flex-wrap gap-2" id="qNav">
          <?php for ($i = 0; $i < $totalQ; $i++): ?>
          <button id="nav<?= $i ?>" onclick="goTo(<?= $i ?>)"
            style="width:36px;height:36px;border-radius:8px;border:2px solid var(--border);background:var(--gray);font-weight:700;font-size:.82rem;cursor:pointer;transition:all .15s;color:var(--muted)">
            <?= $i+1 ?>
          </button>
          <?php endfor; ?>
        </div>
        <div class="d-flex gap-3 mt-3" style="font-size:.72rem;color:var(--muted)">
          <span><span style="display:inline-block;width:12px;height:12px;background:var(--green-l);border:2px solid var(--green);border-radius:3px;margin-right:3px"></span>Sahi</span>
          <span><span style="display:inline-block;width:12px;height:12px;background:var(--red-l);border:2px solid var(--red);border-radius:3px;margin-right:3px"></span>Galat</span>
          <span><span style="display:inline-block;width:12px;height:12px;background:var(--saffron-l);border:2px solid var(--saffron);border-radius:3px;margin-right:3px"></span>Current</span>
        </div>
      </div>

      <!-- Topic selector -->
      <div class="cb-card p-3 mb-3">
        <div style="font-size:.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Topic Change Karo</div>
        <div class="d-flex flex-column gap-1">
          <a href="quiz.php" class="topic-link <?= !$topic ? 'active' : '' ?>">🎲 Mixed (Sab topics)</a>
          <?php foreach ($allTopics as $t): ?>
          <a href="quiz.php?topic=<?= urlencode($t['topic']) ?>" class="topic-link <?= $topic === $t['topic'] ? 'active' : '' ?>"><?= sanitize($t['topic']) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Tip box -->
      <div class="cb-card p-3" style="background:linear-gradient(135deg,var(--navy),var(--navy-m));border:none">
        <div style="font-size:.75rem;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.5px;margin-bottom:6px">💡 Exam Tip</div>
        <div id="tipBox" style="font-size:.82rem;color:rgba(255,255,255,.85);line-height:1.6"></div>
      </div>

    </div>
  </div>
</div>
</div>

<style>
.topic-link{display:block;padding:7px 10px;border-radius:var(--radius-sm);text-decoration:none;color:var(--text);font-size:.85rem;font-weight:500;transition:all .15s}
.topic-link:hover,.topic-link.active{background:var(--saffron-l);color:var(--saffron-d)}
</style>

<script>
const questions = <?= json_encode(array_map(fn($q)=>['id'=>$q['id'],'correct'=>$q['correct_answer']], $qList)) ?>;
let answers    = {};
let startTime  = Date.now();
let timerInt   = setInterval(updateTimer, 1000);
let currentQ   = 0;
let liveScore  = 0;

// TIPS
const tips = [
  "Pehle sawal dhyan se pado — jaldi mat karo.",
  "Elimination method: galat options pehle hatao.",
  "Agar answer pata nahi toh educated guess karo — negative marking nahi hai!",
  "Gujarat GK ke liye GCERT books best source hai.",
  "Police physical test ke liye roz 2km run karo.",
  "Constitution ke articles weekly revise karo.",
  "IPC sections yaad karne ke liye story method try karo.",
  "Mock tests dene se time management improve hota hai.",
];
document.getElementById('tipBox').textContent = tips[Math.floor(Math.random()*tips.length)];

function updateTimer() {
  const s = Math.floor((Date.now()-startTime)/1000);
  document.getElementById('timerDisplay').textContent =
    String(Math.floor(s/60)).padStart(2,'0')+':'+String(s%60).padStart(2,'0');
  // Red alert after 15 mins
  if (s > 900) document.getElementById('timerDisplay').style.color = '#ff4444';
}

function selectAnswer(btn) {
  const qi = parseInt(btn.dataset.qi);
  if (answers[qi] !== undefined) return;

  const sel     = btn.dataset.ans;
  const correct = btn.dataset.correct;
  const isOk    = sel === correct;
  answers[qi]   = { selected:sel, correct:correct, qid:btn.dataset.qid, isCorrect:isOk };

  if (isOk) { liveScore++; document.getElementById('liveScore').textContent = liveScore; }

  // Style all buttons
  document.querySelectorAll(`#opts${qi} .opt-btn`).forEach(b => {
    b.disabled = true;
    if (b.dataset.ans === correct) b.classList.add('correct');
    if (b === btn && !isOk) b.classList.add('wrong');
  });

  // Show explanation
  document.getElementById(`exp${qi}`).classList.remove('d-none');

  // Navigator update
  const navBtn = document.getElementById(`nav${qi}`);
  navBtn.style.background     = isOk ? 'var(--green-l)' : 'var(--red-l)';
  navBtn.style.borderColor    = isOk ? 'var(--green)'   : 'var(--red)';
  navBtn.style.color          = isOk ? 'var(--green)'   : 'var(--red)';

  // Enable next
  document.getElementById(`nxt${qi}`).disabled = false;

  // Progress bar
  const answered = Object.keys(answers).length;
  document.getElementById('progressBar').style.width = (answered/questions.length*100)+'%';

  // Auto-scroll to next btn
  document.getElementById(`nxt${qi}`).scrollIntoView({behavior:'smooth', block:'nearest'});
}

function goTo(i) {
  document.querySelectorAll('.question-slide').forEach(el=>el.classList.add('d-none'));
  document.getElementById(`q${i}`).classList.remove('d-none');
  currentQ = i;
  document.getElementById('qCounter').textContent = `Q ${i+1} / ${questions.length}`;

  // Navigator highlight
  document.querySelectorAll('#qNav button').forEach(b=>b.style.outline='none');
  const cur = document.getElementById(`nav${i}`);
  if (!answers[i]) { cur.style.background='var(--saffron-l)'; cur.style.borderColor='var(--saffron)'; cur.style.color='var(--saffron)'; }
  cur.style.outline='3px solid var(--navy)';

  window.scrollTo({top:0, behavior:'smooth'});
}

function submitQuiz() {
  clearInterval(timerInt);
  const elapsed = Math.floor((Date.now()-startTime)/1000);
  const correct = Object.values(answers).filter(a=>a.isCorrect).length;
  const total   = questions.length;
  const pct     = Math.round(correct/total*100);
  const m       = String(Math.floor(elapsed/60)).padStart(2,'0');
  const s       = String(elapsed%60).padStart(2,'0');

  // Save to DB
  <?php if (isLoggedIn()): ?>
  fetch('api/save_result.php', {
    method:'POST',
    headers:{'Content-Type':'application/json'},
    body: JSON.stringify({
      topic:'<?= addslashes($topic ?: 'Mixed') ?>',
      score:correct, total:total, time:elapsed,
      answers:Object.values(answers)
    })
  }).then(r=>r.json()).then(data=>{
    if (data.rank) {
      document.getElementById('rankReveal').style.display='block';
      document.getElementById('rankNum').textContent='#'+data.rank;
      document.getElementById('rankMsg').textContent = data.rank <= 10
        ? '🔥 Top 10 mein ho! Bahut acha!' : 'Rank improve karne ke liye aur practice karo!';
    }
  });
  <?php endif; ?>

  // Show result
  document.getElementById('quizArea').classList.add('d-none');
  document.getElementById('qNavCard').classList.add('d-none');
  document.getElementById('resultArea').classList.remove('d-none');

  const emojis = pct>=80?'🏆':pct>=60?'😊':pct>=40?'💪':'📚';
  document.getElementById('resEmoji').textContent=emojis;
  document.getElementById('resScore').textContent=`${correct}/${total}`;
  document.getElementById('resCorrect').textContent=correct;
  document.getElementById('resWrong').textContent=total-correct;
  document.getElementById('resTime').textContent=`${m}:${s}`;

  const msgs=['Zabardast! Exam crack karoge tum! 🔥','Acha kiya! Thodi aur practice karo.','Mehnat karo — improvement zaroor aayega!','Ab seriously padhai shuru karo! 📚'];
  document.getElementById('resMsg').textContent=msgs[pct>=80?0:pct>=60?1:pct>=40?2:3];

  // Build review
  let reviewHtml='';
  <?php foreach ($qList as $i => $q): ?>
  (function(){
    const a=answers[<?= $i ?>];
    const isOk=a&&a.isCorrect;
    const opts={A:'<?= addslashes($q['option_a']) ?>',B:'<?= addslashes($q['option_b']) ?>',C:'<?= addslashes($q['option_c']) ?>',D:'<?= addslashes($q['option_d']) ?>'};
    reviewHtml+=`<div class="mb-3 p-3" style="border-radius:8px;border:1px solid var(--border);background:${isOk?'var(--green-l)':'var(--red-l)'}">
      <div style="font-weight:600;font-size:.88rem;margin-bottom:6px">${<?= $i ?>+1}. <?= addslashes($q['question']) ?></div>
      ${a?`<div style="font-size:.82rem">Tumhara jawab: <b>${a.selected}) ${opts[a.selected]}</b></div>`:'<div style="font-size:.82rem;color:var(--muted)">Answer nahi diya</div>'}
      ${!isOk?`<div style="font-size:.82rem;color:var(--green)">Sahi jawab: <b><?= $q['correct_answer'] ?>) ${opts['<?= $q['correct_answer'] ?>']}</b></div>`:''}
      <div style="font-size:.78rem;color:var(--muted);margin-top:4px;font-style:italic"><?= addslashes($q['explanation']) ?></div>
    </div>`;
  })();
  <?php endforeach; ?>
  document.getElementById('reviewArea').innerHTML=reviewHtml;
  window.scrollTo({top:0,behavior:'smooth'});
}

function shareWA() {
  const score = document.getElementById('resScore').textContent;
  const msg   = encodeURIComponent(`🎯 Maine CrackBharti pe Gujarat Police Bharti mock test diya!\nScore: ${score}\nTum bhi try karo — FREE hai!\n<?= SITE_URL ?>`);
  window.open(`https://wa.me/?text=${msg}`,'_blank');
}

// Keyboard shortcuts
document.addEventListener('keydown', e => {
  const map = {'KeyA':'A','KeyB':'B','KeyC':'C','KeyD':'D'};
  if (map[e.code] && answers[currentQ]===undefined) {
    const btn = document.querySelector(`#opts${currentQ} [data-ans="${map[e.code]}"]`);
    if (btn) btn.click();
  }
  if (e.code==='ArrowRight' && answers[currentQ]!==undefined && currentQ<questions.length-1) goTo(currentQ+1);
  if (e.code==='ArrowLeft' && currentQ>0) goTo(currentQ-1);
});

// Init first question highlight
document.getElementById('nav0').style.background='var(--saffron-l)';
document.getElementById('nav0').style.borderColor='var(--saffron)';
document.getElementById('nav0').style.color='var(--saffron)';
</script>
<?php require_once 'includes/footer.php'; ?>