<?php
require_once __DIR__ . '/config.php';
$db          = getDB();
$currentUser = null;
if (isLoggedIn()) {
    $uid         = (int)$_SESSION['user_id'];
    $currentUser = $db->query("SELECT * FROM users WHERE id=$uid LIMIT 1")->fetch_assoc();
    updateStreak($uid);
}
$isPaid = isPaidUser();
?>
<!DOCTYPE html>
<html lang="hi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= isset($pageTitle) ? sanitize($pageTitle).' | ' : '' ?>CrackBharti 🎯</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600;700;800&family=Hind+Vadodara:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root {
  --saffron:#FF6B1A; --saffron-d:#E05500; --saffron-l:#FFF0E8;
  --navy:#0D2137;    --navy-m:#1A3A5C;    --navy-l:#E8EDF2;
  --green:#138A36;   --green-l:#E8F7EC;
  --gold:#F4A200;    --gold-l:#FFF8E8;
  --red:#C0392B;     --red-l:#FDECEA;
  --gray:#F5F7FA;    --border:#E2E8F0;
  --text:#1A2332;    --muted:#5A6A7E;
  --radius:12px;     --radius-sm:8px;
  --shadow:0 2px 8px rgba(13,33,55,.08);
  --shadow-md:0 4px 20px rgba(13,33,55,.12);
}
*{box-sizing:border-box}
body{font-family:'Hind Vadodara',sans-serif;background:var(--gray);color:var(--text);min-height:100vh}
h1,h2,h3,h4,h5,.baloo{font-family:'Baloo 2',sans-serif}

/* NAVBAR */
.cb-nav{background:var(--navy);border-bottom:3px solid var(--saffron);position:sticky;top:0;z-index:1000;box-shadow:var(--shadow-md)}
.cb-nav .navbar-brand{font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.5rem;color:#fff!important;padding:12px 0}
.cb-nav .navbar-brand span{color:var(--saffron)}
.cb-nav .nav-link{color:rgba(255,255,255,.8)!important;font-weight:500;padding:18px 14px!important;font-size:.9rem;transition:color .2s}
.cb-nav .nav-link:hover,.cb-nav .nav-link.active{color:var(--saffron)!important}
.cb-nav .nav-link.active{border-bottom:3px solid var(--saffron);margin-bottom:-3px}
.btn-nav{background:var(--saffron);color:#fff!important;border-radius:6px!important;padding:8px 18px!important;font-weight:700!important;transition:all .2s}
.btn-nav:hover{background:var(--saffron-d)!important;transform:translateY(-1px)}
.user-chip{background:rgba(255,255,255,.1);border-radius:20px;padding:6px 14px;display:flex;align-items:center;gap:6px;color:#fff;font-size:.85rem}
.pro-badge{background:var(--gold);color:var(--navy);font-size:.6rem;font-weight:800;padding:1px 6px;border-radius:10px;text-transform:uppercase;letter-spacing:.5px}
.streak-badge{background:rgba(255,107,26,.25);color:#ffaa66;font-size:.65rem;font-weight:700;padding:1px 7px;border-radius:10px}

/* CARDS */
.cb-card{background:#fff;border-radius:var(--radius);border:1px solid var(--border);box-shadow:var(--shadow);transition:box-shadow .2s,transform .2s}
.cb-card:hover{box-shadow:var(--shadow-md);transform:translateY(-2px)}

/* BUTTONS */
.btn-saffron{background:var(--saffron);color:#fff;border:none;border-radius:var(--radius-sm);font-weight:700;font-family:'Baloo 2',sans-serif;transition:all .2s}
.btn-saffron:hover{background:var(--saffron-d);color:#fff;transform:translateY(-1px);box-shadow:0 4px 12px rgba(255,107,26,.35)}
.btn-navy{background:var(--navy);color:#fff;border:none;border-radius:var(--radius-sm);font-weight:700;font-family:'Baloo 2',sans-serif;transition:background .2s}
.btn-navy:hover{background:var(--navy-m);color:#fff}
.btn-outline-saffron{background:transparent;color:var(--saffron);border:2px solid var(--saffron);border-radius:var(--radius-sm);font-weight:700;font-family:'Baloo 2',sans-serif;transition:all .2s}
.btn-outline-saffron:hover{background:var(--saffron);color:#fff}

/* MISC */
.sec-title{font-family:'Baloo 2',sans-serif;font-weight:800;color:var(--navy)}
.topic-badge{background:var(--saffron-l);color:var(--saffron-d);border-radius:20px;padding:3px 12px;font-size:.78rem;font-weight:600}
.diff-easy{background:var(--green-l);color:var(--green)}
.diff-medium{background:var(--gold-l);color:#B87800}
.diff-hard{background:var(--red-l);color:var(--red)}
.alert-strip{background:linear-gradient(90deg,var(--saffron),var(--gold));color:#fff;text-align:center;padding:8px;font-size:.85rem;font-weight:600}
.countdown-box{background:linear-gradient(135deg,var(--navy),var(--navy-m));border-radius:var(--radius);color:#fff;padding:16px 20px}
.cd-num{font-family:'Baloo 2',sans-serif;font-size:2rem;font-weight:800;color:var(--saffron);line-height:1}
.cd-label{font-size:.65rem;opacity:.7;text-transform:uppercase;letter-spacing:.5px;margin-top:2px}
.toast-container{position:fixed;top:70px;right:20px;z-index:9999}
.cb-footer{background:var(--navy);color:rgba(255,255,255,.7);padding:32px 0 20px;margin-top:60px}
.cb-footer a{color:rgba(255,255,255,.7);text-decoration:none}
.cb-footer a:hover{color:var(--saffron)}

/* QUIZ specific */
.opt-btn{background:var(--gray);border:2px solid var(--border);border-radius:var(--radius-sm);color:var(--text);font-size:.92rem;transition:all .15s;cursor:pointer;text-align:left;width:100%;padding:13px 16px;margin-bottom:8px;display:flex;align-items:center;gap:12px}
.opt-btn:hover:not(:disabled){background:#fff;border-color:var(--saffron);box-shadow:0 2px 8px rgba(255,107,26,.15)}
.opt-btn.correct{background:#E8F7EC!important;border-color:var(--green)!important;color:var(--green)!important}
.opt-btn.wrong{background:var(--red-l)!important;border-color:var(--red)!important;color:var(--red)!important}
.opt-btn.selected-wrong{background:var(--red-l)!important;border-color:var(--red)!important}
.opt-letter{width:30px;height:30px;border-radius:50%;background:var(--border);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.82rem;flex-shrink:0;transition:all .15s}
.opt-btn.correct .opt-letter{background:var(--green);color:#fff}
.opt-btn.wrong .opt-letter,.opt-btn.selected-wrong .opt-letter{background:var(--red);color:#fff}
.q-num-badge{width:38px;height:38px;border-radius:50%;background:var(--saffron);display:flex;align-items:center;justify-content:center;font-family:'Baloo 2',sans-serif;font-weight:800;color:#fff;font-size:.9rem;flex-shrink:0}
.exp-box{background:linear-gradient(135deg,var(--green-l),#f0fdf4);border-radius:var(--radius-sm);border-left:4px solid var(--green);padding:14px 16px;margin-top:12px}

@media(max-width:576px){
  .cb-nav .nav-link{padding:12px 8px!important;font-size:.8rem}
  .cd-num{font-size:1.5rem}
}
</style>
</head>
<body>

<?php if (isLoggedIn() && !$isPaid): ?>
<div class="alert-strip">
  ⚡ Free account — sirf <?= FREE_QUESTIONS ?> questions.
  <a href="pricing.php" class="text-white fw-bold ms-2">₹<?= PRICE_MONTHLY ?>/month mein unlimited upgrade karo →</a>
</div>
<?php endif; ?>

<nav class="cb-nav navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">Crack<span>Bharti</span> 🎯</a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <i class="bi bi-list fs-4" style="color:#fff"></i>
    </button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='index.php'?'active':'' ?>" href="index.php"><i class="bi bi-house me-1"></i>Home</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='quiz.php'?'active':'' ?>" href="quiz.php"><i class="bi bi-pencil-square me-1"></i>Practice</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='leaderboard.php'?'active':'' ?>" href="leaderboard.php"><i class="bi bi-trophy me-1"></i>Leaderboard</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='referral.php'?'active':'' ?>" href="referral.php"><i class="bi bi-trophy me-1"></i>Referral</a></li>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='pricing.php'?'active':'' ?>" href="pricing.php"><i class="bi bi-star me-1"></i>Pricing</a></li>
        <?php if (isAdmin()): ?>
        <li class="nav-item"><a class="nav-link <?= basename($_SERVER['PHP_SELF'])=='admin.php'?'active':'' ?>" href="admin.php"><i class="bi bi-gear me-1"></i>Admin</a></li>
        <?php endif; ?>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <?php if (isLoggedIn()): ?>
          <div class="user-chip">
            <i class="bi bi-person-circle"></i>
            <span><?= sanitize(explode(' ',$currentUser['name'])[0]) ?></span>
            <?php if ($isPaid): ?><span class="pro-badge">PRO</span><?php endif; ?>
            <?php if ($currentUser['streak_days'] > 1): ?>
              <span class="streak-badge">🔥<?= $currentUser['streak_days'] ?></span>
            <?php endif; ?>
          </div>
          <a href="dashboard.php" class="btn btn-sm btn-outline-light">Dashboard</a>
          <a href="logout.php" class="btn btn-sm" style="color:rgba(255,255,255,.5)">Logout</a>
        <?php else: ?>
          <a href="login.php" class="nav-link text-white-50">Login</a>
          <a href="register.php" class="btn btn-sm btn-nav">Free mein shuru karo</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<div class="toast-container" id="toastBox"></div>