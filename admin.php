<?php
$pageTitle = 'Admin Panel';
require_once 'includes/header.php';
if (!isAdmin()) redirect('index.php');

// Determine active tab (for maintaining tab after search)
$activeTab = isset($_GET['active_tab']) ? $_GET['active_tab'] : 'tabPay';

// Handle actions (unchanged)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'approve') {
        $pid = $_POST['pid']; $uid = $_POST['uid']; $months = (int)($_POST['months'] ?? 1);
        $expiry = date('Y-m-d', strtotime("+$months months"));
        $db->query("UPDATE payments SET status='approved' WHERE id=$pid");
        $db->query("UPDATE users SET is_active=1, expiry_date='$expiry' WHERE id=$uid");
        $raw = $db->query("SELECT * FROM users WHERE id=$uid ");
        $user = $raw->fetch_assoc();

        if (isset($user['referred_by']) && $user['referred_by'] > 0) {
            $refId = $user['referred_by'];
            $db->query("UPDATE users SET is_active=1, expiry_date = DATE_ADD(expiry_date, INTERVAL 7 DAY) WHERE id=$refId");
            $db->query("UPDATE referrals SET reward_given=1 WHERE referrer_id=$refId AND referred_id=$uid");
        }
        $_SESSION['flash'] = ['msg' => 'Payment approved! User activated.', 'type' => 'success'];
    }
    if ($action === 'reject') {
        $pid = $_POST['pid'];
        $db->query("UPDATE payments SET status='rejected' WHERE id=$pid");
        $_SESSION['flash'] = ['msg' => 'Payment rejected.', 'type' => 'warning'];
    }
    if ($action === 'add_q') {
        $q  = $db->real_escape_string($_POST['question'] ?? '');
        $oa = $db->real_escape_string($_POST['oa'] ?? '');
        $ob = $db->real_escape_string($_POST['ob'] ?? '');
        $oc = $db->real_escape_string($_POST['oc'] ?? '');
        $od = $db->real_escape_string($_POST['od'] ?? '');
        $ans = $db->real_escape_string($_POST['correct'] ?? 'A');
        $exp = $db->real_escape_string($_POST['explanation'] ?? '');
        $top = $db->real_escape_string($_POST['topic'] ?? 'General');
        $dif = $db->real_escape_string($_POST['difficulty'] ?? 'medium');
        $db->query("INSERT INTO questions (question,option_a,option_b,option_c,option_d,correct_answer,explanation,topic,difficulty,source) VALUES ('$q','$oa','$ob','$oc','$od','$ans','$exp','$top','$dif','admin')");
        $_SESSION['flash'] = ['msg' => 'Question add ho gaya!', 'type' => 'success'];
    }
    if ($action === 'bulk_import') {
        $json = $_POST['json_data'] ?? '';
        $arr  = json_decode($json, true);
        $count = 0;
        if (is_array($arr)) {
            foreach ($arr as $q) {
                if (empty($q['question'])) continue;
                $qu = $db->real_escape_string($q['question']);
                $oa = $db->real_escape_string($q['option_a'] ?? ($q['options'][0] ?? ''));
                $ob = $db->real_escape_string($q['option_b'] ?? ($q['options'][1] ?? ''));
                $oc = $db->real_escape_string($q['option_c'] ?? ($q['options'][2] ?? ''));
                $od = $db->real_escape_string($q['option_d'] ?? ($q['options'][3] ?? ''));
                $ans = $db->real_escape_string($q['correct'] ?? $q['correct_answer'] ?? 'A');
                $exp = $db->real_escape_string($q['explanation'] ?? '');
                $top = $db->real_escape_string($q['topic'] ?? 'General');
                $dif = $db->real_escape_string($q['difficulty'] ?? 'medium');
                $db->query("INSERT INTO questions (question,option_a,option_b,option_c,option_d,correct_answer,explanation,topic,difficulty,source) VALUES ('$qu','$oa','$ob','$oc','$od','$ans','$exp','$top','$dif','bulk')");
                $count++;
            }
        }
        $_SESSION['flash'] = ['msg' => "$count questions import ho gaye!", 'type' => 'success'];
    }
    if ($action === 'del_q') {
        $qid = (int)$_POST['qid'];
        $db->query("UPDATE questions SET is_active=0 WHERE id=$qid");
        $_SESSION['flash'] = ['msg' => 'Question delete ho gaya.', 'type' => 'warning'];
    }
    if ($action === 'activate_user') {
        $uid = (int)$_POST['uid'];
        $expiry = date('Y-m-d', strtotime('+1 month'));
        $db->query("UPDATE users SET is_active=1, expiry_date='$expiry' WHERE id=$uid");
        $_SESSION['flash'] = ['msg' => 'User activated!', 'type' => 'success'];
    }
    if ($action === 'deactivate_user') {
        $uid = (int)$_POST['uid'];
        $db->query("UPDATE users SET is_active=0 WHERE id=$uid");
        $_SESSION['flash'] = ['msg' => 'User deactivated.', 'type' => 'warning'];
    }
    redirect('admin.php?active_tab=' . $activeTab);
}

// Stats (unchanged)
$stats = [
    'users' => $db->query("SELECT COUNT(*) FROM users WHERE is_dummy=0")->fetch_row()[0],
    'paid'  => $db->query("SELECT COUNT(*) FROM users WHERE is_active=1 AND is_dummy=0 AND id>1")->fetch_row()[0],
    'q'     => $db->query("SELECT COUNT(*) FROM questions WHERE is_active=1")->fetch_row()[0],
    'pay'   => $db->query("SELECT COUNT(*) FROM payments WHERE status='pending'")->fetch_row()[0],
];

// --- Payments with search ---
$paySearch = isset($_GET['pay_search']) ? trim($_GET['pay_search']) : '';
$payWhere = "p.status='pending'";
if ($paySearch !== '') {
    $searchEscaped = $db->real_escape_string($paySearch);
    $payWhere .= " AND (u.name LIKE '%$searchEscaped%' OR u.phone LIKE '%$searchEscaped%' OR p.utr_number LIKE '%$searchEscaped%')";
}
$pendingPays = $db->query("SELECT p.*, u.name, u.phone FROM payments p JOIN users u ON p.user_id=u.id WHERE $payWhere ORDER BY p.created_at DESC LIMIT 15");

// --- Users with search ---
$userSearch = isset($_GET['user_search']) ? trim($_GET['user_search']) : '';
$userWhere = "is_dummy=0 AND id>1";
if ($userSearch !== '') {
    $searchEscaped = $db->real_escape_string($userSearch);
    $userWhere .= " AND (name LIKE '%$searchEscaped%' OR phone LIKE '%$searchEscaped%')";
}
$allUsers = $db->query("SELECT * FROM users WHERE $userWhere ORDER BY created_at DESC LIMIT 20");

$allQuestions = $db->query("SELECT * FROM questions WHERE is_active=1 ORDER BY id DESC LIMIT 30");
$topics = ['Gujarat GK','Police Rules','Legal','Constitution','Current Affairs','Science','Reasoning','History','General'];
?>
<div class="container py-4">
  <h2 class="sec-title mb-4">🛠️ Admin Panel</h2>

  <!-- Stats (unchanged) -->
  <div class="row g-3 mb-4">
    <?php foreach([['bi-people','Users',$stats['users'],'var(--navy)'],['bi-star','Paid',$stats['paid'],'var(--gold)'],['bi-question-circle','Questions',$stats['q'],'var(--green)'],['bi-credit-card','Pending Payments',$stats['pay'],'var(--saffron)']] as $s): ?>
    <div class="col-6 col-md-3">
      <div class="cb-card p-3 text-center">
        <i class="bi <?= $s[0] ?>" style="color:<?= $s[3] ?>;font-size:1.3rem"></i>
        <div style="font-family:'Baloo 2',sans-serif;font-size:2rem;font-weight:800;color:<?= $s[3] ?>"><?= $s[1]==='Paid'&&$s[2]==0?'0':$s[2] ?></div>
        <div style="font-size:.78rem;color:var(--muted)"><?= $s[1] ?></div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- Tabs (with active tab preservation) -->
  <ul class="nav nav-tabs mb-4" id="adminTabs">
    <li class="nav-item"><a class="nav-link <?= $activeTab=='tabPay' ? 'active' : '' ?>" data-bs-toggle="tab" href="#tabPay">💰 Payments <?= $stats['pay']>0?"<span class='badge bg-danger'>{$stats['pay']}</span>":'' ?></a></li>
    <li class="nav-item"><a class="nav-link <?= $activeTab=='tabAddQ' ? 'active' : '' ?>" data-bs-toggle="tab" href="#tabAddQ">➕ Add Question</a></li>
    <li class="nav-item"><a class="nav-link <?= $activeTab=='tabBulk' ? 'active' : '' ?>" data-bs-toggle="tab" href="#tabBulk">📦 Bulk Import</a></li>
    <li class="nav-item"><a class="nav-link <?= $activeTab=='tabQList' ? 'active' : '' ?>" data-bs-toggle="tab" href="#tabQList">📋 Questions</a></li>
    <li class="nav-item"><a class="nav-link <?= $activeTab=='tabUsers' ? 'active' : '' ?>" data-bs-toggle="tab" href="#tabUsers">👥 Users</a></li>
  </ul>

  <div class="tab-content">

    <!-- PAYMENTS (with search bar) -->
    <div class="tab-pane fade <?= $activeTab=='tabPay' ? 'show active' : '' ?>" id="tabPay">
      <div class="cb-card p-4">
        <h5 class="sec-title mb-3" style="font-size:1rem">Pending Payments</h5>
        <!-- Search form -->
        <form method="GET" class="mb-3" action="">
          <input type="hidden" name="active_tab" value="tabPay">
          <div class="input-group" style="max-width: 350px;">
            <input type="text" name="pay_search" class="form-control" placeholder="Search by name, phone, UTR" value="<?= htmlspecialchars($paySearch) ?>">
            <button class="btn btn-saffron" type="submit"><i class="bi bi-search"></i> Search</button>
            <?php if ($paySearch !== ''): ?>
            <a href="?active_tab=tabPay" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
          </div>
        </form>

        <?php if($pendingPays->num_rows===0): ?>
          <p class="text-muted text-center py-3">Koi pending payment nahi. 🎉</p>
        <?php else: ?>
          <?php while($p=$pendingPays->fetch_assoc()): ?>
          <div class="p-3 mb-2" style="background:var(--gold-l);border-radius:8px;border:1px solid rgba(244,162,0,.3)">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
              <div>
                <div style="font-weight:700"><?= sanitize($p['name']) ?></div>
                <div style="font-size:.78rem;color:var(--muted)"><?= $p['phone'] ?> · UTR: <?= sanitize($p['utr_number']) ?> · ₹<?= $p['amount'] ?></div>
                <div style="font-size:.72rem;color:var(--muted)"><?= $p['created_at'] ?></div>
              </div>
              <div class="d-flex gap-2">
                <form method="POST" class="d-inline">
                  <input type="hidden" name="action" value="approve">
                  <input type="hidden" name="pid" value="<?= $p['id'] ?>">
                  <input type="hidden" name="uid" value="<?= $p['user_id'] ?>">
                  <button class="btn btn-sm btn-saffron">✓ Approve</button>
                </form>
                <form method="POST" class="d-inline">
                  <input type="hidden" name="action" value="reject">
                  <input type="hidden" name="pid" value="<?= $p['id'] ?>">
                  <button class="btn btn-sm btn-outline-secondary">✗ Reject</button>
                </form>
              </div>
            </div>
          </div>
          <?php endwhile; ?>
        <?php endif; ?>
      </div>
    </div>

    <!-- ADD QUESTION (unchanged) -->
    <div class="tab-pane fade <?= $activeTab=='tabAddQ' ? 'show active' : '' ?>" id="tabAddQ">
      <div class="cb-card p-4">
        <h5 class="sec-title mb-3" style="font-size:1rem">Naya Question Add Karo</h5>
        <form method="POST">
          <input type="hidden" name="action" value="add_q">
          <div class="mb-3"><textarea name="question" class="form-control" rows="3" placeholder="Question text..." required style="border-radius:8px;font-size:.88rem"></textarea></div>
          <div class="row g-2 mb-3">
            <div class="col-md-6"><input type="text" name="oa" class="form-control" placeholder="Option A" required style="border-radius:8px;font-size:.85rem"></div>
            <div class="col-md-6"><input type="text" name="ob" class="form-control" placeholder="Option B" required style="border-radius:8px;font-size:.85rem"></div>
            <div class="col-md-6"><input type="text" name="oc" class="form-control" placeholder="Option C" required style="border-radius:8px;font-size:.85rem"></div>
            <div class="col-md-6"><input type="text" name="od" class="form-control" placeholder="Option D" required style="border-radius:8px;font-size:.85rem"></div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-4"><select name="correct" class="form-select" style="border-radius:8px;font-size:.85rem"><option value="A">Correct: A</option><option value="B">B</option><option value="C">C</option><option value="D">D</option></select></div>
            <div class="col-4"><select name="topic" class="form-select" style="border-radius:8px;font-size:.85rem"><?php foreach($topics as $t) echo "<option>$t</option>"; ?></select></div>
            <div class="col-4"><select name="difficulty" class="form-select" style="border-radius:8px;font-size:.85rem"><option value="easy">Easy</option><option value="medium" selected>Medium</option><option value="hard">Hard</option></select></div>
          </div>
          <textarea name="explanation" class="form-control mb-3" rows="2" placeholder="Explanation (optional)" style="border-radius:8px;font-size:.82rem"></textarea>
          <button type="submit" class="btn btn-saffron w-100"><i class="bi bi-plus-circle me-1"></i>Question Add Karo</button>
        </form>
      </div>
    </div>

    <!-- BULK IMPORT (unchanged) -->
    <div class="tab-pane fade <?= $activeTab=='tabBulk' ? 'show active' : '' ?>" id="tabBulk">
      <div class="cb-card p-4">
        <h5 class="sec-title mb-2" style="font-size:1rem">📦 Bulk JSON Import</h5>
        <p class="text-muted" style="font-size:.85rem">Claude/ChatGPT se generate karo aur yahan paste karo. Each question format:</p>
        <div style="background:#1e293b;border-radius:8px;padding:14px;font-family:monospace;font-size:.78rem;color:#7ec8e3;margin-bottom:16px">
[<br>
&nbsp;&nbsp;{<br>
&nbsp;&nbsp;&nbsp;"question": "Gujarat ki rajdhani?",<br>
&nbsp;&nbsp;&nbsp;"option_a": "Ahmedabad",<br>
&nbsp;&nbsp;&nbsp;"option_b": "Surat",<br>
&nbsp;&nbsp;&nbsp;"option_c": "Gandhinagar",<br>
&nbsp;&nbsp;&nbsp;"option_d": "Vadodara",<br>
&nbsp;&nbsp;&nbsp;"correct": "C",<br>
&nbsp;&nbsp;&nbsp;"explanation": "Gandhinagar 1970 se...",<br>
&nbsp;&nbsp;&nbsp;"topic": "Gujarat GK",<br>
&nbsp;&nbsp;&nbsp;"difficulty": "easy"<br>
&nbsp;&nbsp;}<br>
]
        </div>
        <form method="POST">
          <input type="hidden" name="action" value="bulk_import">
          <textarea name="json_data" class="form-control mb-3" rows="12" placeholder='[{"question":"...","option_a":"...","option_b":"...","option_c":"...","option_d":"...","correct":"A","explanation":"...","topic":"Gujarat GK","difficulty":"easy"}]' style="border-radius:8px;font-family:monospace;font-size:.82rem"></textarea>
          <button type="submit" class="btn btn-navy w-100"><i class="bi bi-upload me-1"></i>Import Questions</button>
        </form>
      </div>
    </div>

    <!-- QUESTIONS LIST (unchanged) -->
    <div class="tab-pane fade <?= $activeTab=='tabQList' ? 'show active' : '' ?>" id="tabQList">
      <div class="cb-card p-4">
        <h5 class="sec-title mb-3" style="font-size:1rem">Questions (Last 30)</h5>
        <div class="table-responsive">
          <table class="table" style="font-size:.83rem">
            <thead><tr style="color:var(--muted);font-size:.75rem"><th>#</th><th>Question</th><th>Topic</th><th>Diff</th><th>Correct</th><th>Action</th> </tr></thead>
            <tbody>
            <?php while($q=$allQuestions->fetch_assoc()): ?>
             <tr>
              <td><?= $q['id'] ?></td>
              <td style="max-width:300px;font-size:.8rem"><?= sanitize(substr($q['question'],0,80)) ?>...</td>
              <td><span class="topic-badge" style="font-size:.7rem"><?= sanitize($q['topic']) ?></span></td>
              <td><span class="diff-<?= $q['difficulty'] ?>" style="border-radius:10px;padding:2px 8px;font-size:.7rem;font-weight:600"><?= $q['difficulty'] ?></span></td>
              <td style="font-weight:700;color:var(--green)"><?= $q['correct_answer'] ?></td>
              <td>
                <form method="POST" onsubmit="return confirm('Delete karein?')">
                  <input type="hidden" name="action" value="del_q">
                  <input type="hidden" name="qid" value="<?= $q['id'] ?>">
                  <button class="btn btn-sm btn-outline-danger" style="font-size:.75rem;padding:2px 8px">Delete</button>
                </form>
              </td>
             </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- USERS (with search bar) -->
    <div class="tab-pane fade <?= $activeTab=='tabUsers' ? 'show active' : '' ?>" id="tabUsers">
      <div class="cb-card p-4">
        <h5 class="sec-title mb-3" style="font-size:1rem">Registered Users (Last 20)</h5>
        <!-- Search form -->
        <form method="GET" class="mb-3" action="">
          <input type="hidden" name="active_tab" value="tabUsers">
          <div class="input-group" style="max-width: 350px;">
            <input type="text" name="user_search" class="form-control" placeholder="Search by name or phone" value="<?= htmlspecialchars($userSearch) ?>">
            <button class="btn btn-saffron" type="submit"><i class="bi bi-search"></i> Search</button>
            <?php if ($userSearch !== ''): ?>
            <a href="?active_tab=tabUsers" class="btn btn-outline-secondary">Reset</a>
            <?php endif; ?>
          </div>
        </form>

        <div class="table-responsive">
          <table class="table" style="font-size:.83rem">
            <thead><tr style="color:var(--muted);font-size:.75rem"><th>#</th><th>Name</th><th>Phone</th><th>Status</th><th>Expiry</th><th>Tests</th><th>Action</th> </tr></thead>
            <tbody>
            <?php while($u=$allUsers->fetch_assoc()): ?>
             <tr>
              <td><?= $u['id'] ?></td>
              <td style="font-weight:600"><?= sanitize($u['name']) ?></td>
              <td><?= $u['phone'] ?></td>
              <td><?php if($u['is_active']): ?><span style="color:var(--green);font-size:.75rem;font-weight:700">✅ Active</span><?php else: ?><span style="color:var(--muted);font-size:.75rem">Free</span><?php endif; ?></td>
              <td style="font-size:.78rem;color:var(--muted)"><?= $u['expiry_date'] ?: '-' ?></td>
              <td><?= $u['tests_taken'] ?></td>
              <td>
                <?php if(!$u['is_active']): ?>
                <form method="POST" class="d-inline"><input type="hidden" name="action" value="activate_user"><input type="hidden" name="uid" value="<?= $u['id'] ?>"><button class="btn btn-sm btn-saffron" style="font-size:.72rem;padding:3px 8px">Activate</button></form>
                <?php else: ?>
                <form method="POST" class="d-inline"><input type="hidden" name="action" value="deactivate_user"><input type="hidden" name="uid" value="<?= $u['id'] ?>"><button class="btn btn-sm btn-outline-secondary" style="font-size:.72px;padding:3px 8px">Deactivate</button></form>
                <?php endif; ?>
              </td>
             </tr>
            <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>