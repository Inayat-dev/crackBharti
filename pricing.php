<?php
$pageTitle = 'Pricing';
require_once 'includes/header.php';
$msg=''; $msgType='';

if ($_SERVER['REQUEST_METHOD']==='POST' && isLoggedIn()) {
    $utr = sanitize($_POST['utr'] ?? '');
    $uid = (int)$_SESSION['user_id'];

    // ── Rate Limit: max 3 UTR submissions per user per 24 hours ──
    $windowStart = date('Y-m-d H:i:s', strtotime('-24 hours'));
    $recentCount = (int)$db->query(
        "SELECT COUNT(*) FROM payments
         WHERE user_id=$uid AND created_at >= '$windowStart'"
    )->fetch_row()[0];

    if ($recentCount >= 3) {
        $msg = '⏳ Aapne aaj bahut zyada requests submit ki hain. 24 ghante baad dobara try karo ya WhatsApp karo: +91 ' . WHATSAPP_NO;
        $msgType = 'danger';
    } elseif (!$utr || strlen($utr) < 6) {
        $msg = 'Valid UTR/Transaction number daalo (minimum 6 characters).';
        $msgType = 'danger';
    } elseif (!preg_match('/^[A-Za-z0-9]{6,30}$/', $utr)) {
        $msg = 'UTR sirf numbers aur letters se hona chahiye (6–30 characters).';
        $msgType = 'danger';
    } else {
        // Duplicate UTR check
        $dupChk = $db->prepare("SELECT id FROM payments WHERE utr_number=?");
        $dupChk->bind_param('s', $utr); $dupChk->execute();
        if ($dupChk->get_result()->num_rows > 0) {
            $msg = '⚠️ Yeh UTR already submit ho chuka hai. Sahi UTR daalo ya WhatsApp karo.';
            $msgType = 'danger';
        } else {
            $amt  = PRICE_MONTHLY;
            $stmt = $db->prepare("INSERT INTO payments (user_id, amount, utr_number) VALUES (?, ?, ?)");
            $stmt->bind_param('ids', $uid, $amt, $utr);
            $stmt->execute();

            // ── Credit 7-day subscription immediately on submission ──
            $today      = date('Y-m-d');
            $existExpiry = $db->query("SELECT expiry_date, is_active FROM users WHERE id=$uid LIMIT 1")->fetch_assoc();
            // If user already has an active future expiry, extend from that date; else start from today
            if ($existExpiry['is_active'] && $existExpiry['expiry_date'] && $existExpiry['expiry_date'] >= $today) {
                $baseDate = $existExpiry['expiry_date'];
            } else {
                $baseDate = $today;
            }
            $newExpiry = date('Y-m-d', strtotime($baseDate . ' +' . TRIAL_DAYS . ' days'));
            $db->query("UPDATE users SET is_active=1, expiry_date='$newExpiry' WHERE id=$uid");

            $msg = '✅ Payment request submit ho gayi! Aapko ' . TRIAL_DAYS . ' din ka free access diya gaya hai. Full activation ke liye WhatsApp karo: +91 ' . WHATSAPP_NO;
            $msgType = 'success';
            $isPaid = true; // refresh state so button shows active
        }
    }
}
?>
<div class="container py-5">
  <div class="text-center mb-5">
    <h2 class="sec-title" style="font-size:2rem">Simple, Affordable Pricing</h2>
    <p class="text-muted">No hidden fees. UPI se pay karo. Cancel anytime.</p>
  </div>
  <div class="row justify-content-center g-4 mb-5">
    <!-- Free -->
    <div class="col-md-4 col-lg-3">
      <div class="cb-card p-4 h-100 text-center">
        <div style="font-size:2rem;margin-bottom:12px">🎓</div>
        <h4 style="font-family:'Baloo 2',sans-serif;font-weight:800">Free</h4>
        <div style="font-size:2rem;font-weight:800;color:var(--muted);margin:12px 0">₹0</div>
        <div class="text-muted mb-4" style="font-size:.85rem">Hamesha free</div>
        <ul style="list-style:none;padding:0;text-align:left;margin-bottom:24px">
          <?php foreach(['✅ '.FREE_QUESTIONS.' questions practice','✅ Score + Rank','✅ Leaderboard access','❌ Unlimited questions','❌ All topics','❌ Analytics'] as $f): ?>
          <li style="padding:6px 0;font-size:.88rem;color:<?= str_starts_with($f,'❌')?'var(--muted)':'var(--text)' ?>"><?= $f ?></li>
          <?php endforeach; ?>
        </ul>
        <?php if(!isLoggedIn()): ?><a href="register.php" class="btn btn-outline-saffron w-100">Register Karo</a>
        <?php else: ?><button class="btn btn-outline-secondary w-100" disabled>Current Plan</button><?php endif; ?>
      </div>
    </div>
    <!-- Pro -->
    <div class="col-md-4 col-lg-3">
      <div class="cb-card p-4 h-100 text-center" style="border-color:var(--saffron);box-shadow:0 8px 30px rgba(255,107,26,.2);position:relative">
        <div style="position:absolute;top:-14px;left:50%;transform:translateX(-50%);background:var(--saffron);color:#fff;padding:4px 16px;border-radius:20px;font-size:.75rem;font-weight:700;white-space:nowrap">⭐ MOST POPULAR</div>
        <div style="font-size:2rem;margin-bottom:12px">🔥</div>
        <h4 style="font-family:'Baloo 2',sans-serif;font-weight:800">PRO</h4>
        <div style="font-size:2.5rem;font-weight:800;color:var(--saffron);margin:12px 0">₹<?= PRICE_MONTHLY ?></div>
        <div class="text-muted mb-4" style="font-size:.85rem">per month</div>
        <ul style="list-style:none;padding:0;text-align:left;margin-bottom:24px">
          <?php foreach(['✅ Unlimited questions (500+)','✅ Sabi exam topics','✅ Detailed explanations','✅ Performance analytics','✅ Leaderboard rank','✅ Monthly new questions','✅ Priority WhatsApp support'] as $f): ?>
          <li style="padding:6px 0;font-size:.88rem"><?= $f ?></li>
          <?php endforeach; ?>
        </ul>
        <?php if($isPaid): ?>
          <button class="btn btn-saffron w-100" disabled>✅ Active Plan</button>
        <?php else: ?>
          <a href="#pay" class="btn btn-saffron w-100" onclick="document.getElementById('pay').scrollIntoView({behavior:'smooth'});return false">Abhi Upgrade Karo ↓</a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Payment section -->
  <?php if (!$isPaid): ?>
  <div class="row justify-content-center" id="pay">
    <div class="col-md-7 col-lg-5">
      <div class="cb-card p-4">
        <h5 class="sec-title mb-4 text-center">Payment Kaise Karein?</h5>
        <?php if($msg): ?>
        <div class="alert border-0 rounded-3 mb-4" style="background:<?= $msgType==='success'?'var(--green-l)':'var(--red-l)' ?>;color:<?= $msgType==='success'?'var(--green)':'var(--red)' ?>"><?= $msg ?></div>
        <?php endif; ?>
        <div class="text-center p-4 mb-4" style="background:var(--saffron-l);border-radius:var(--radius);border:2px dashed var(--saffron)">
          <div style="font-size:.72rem;color:var(--saffron);font-weight:700;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px">Step 1: UPI se ₹<?= PRICE_MONTHLY ?> bhejo</div>
          <div style="font-family:'Baloo 2',sans-serif;font-size:1.4rem;font-weight:800;color:var(--navy)"><?= UPI_ID ?></div>
          <button onclick="navigator.clipboard.writeText('<?= UPI_ID ?>').then(()=>showToast('UPI ID copy ho gayi!','success'))" class="btn btn-outline-saffron btn-sm mt-2"><i class="bi bi-clipboard me-1"></i>Copy UPI ID</button>
        </div>
        <div style="font-size:.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Step 2: UTR Number submit karo</div>
        <?php if(isLoggedIn()): ?>
        <form method="POST" id="utrForm">
          <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.85rem">UTR / Transaction ID *</label>
            <input
              type="text"
              name="utr"
              id="utrInput"
              class="form-control"
              placeholder="e.g. 421234567890"
              required
              minlength="6"
              maxlength="30"
              pattern="[A-Za-z0-9]{6,30}"
              autocomplete="off"
              oninput="validateUTR(this)"
              style="border-radius:8px;padding:10px 14px"
            >
            <div id="utrHelp" style="font-size:.75rem;color:var(--muted);margin-top:4px">PhonePe / GPay / Paytm app mein transaction history mein milega</div>
            <div id="utrError" style="font-size:.75rem;color:var(--red);margin-top:4px;display:none"></div>
          </div>
          <!-- Rate limit notice -->
          <div class="mb-3 p-2" style="background:var(--gray);border-radius:8px;font-size:.75rem;color:var(--muted)">
            <i class="bi bi-info-circle me-1"></i>Aap 24 ghante mein maximum <strong>3 baar</strong> UTR submit kar sakte ho.
          </div>
          <button type="submit" id="submitBtn" class="btn btn-saffron w-100 py-3" onclick="return confirmSubmit()">
            <i class="bi bi-send me-2"></i>Submit Karo
          </button>
        </form>
        <?php else: ?>
        <div class="alert border-0" style="background:var(--gold-l);color:#B87800;border-radius:8px"><i class="bi bi-info-circle me-2"></i>Payment ke liye <a href="register.php" style="color:#B87800;font-weight:700">pehle register karo</a>.</div>
        <?php endif; ?>
        <div class="mt-3 p-3" style="background:var(--gray);border-radius:8px;font-size:.78rem;color:var(--muted);line-height:1.7">
          <strong>Note:</strong> Submit karne par aapko <?= TRIAL_DAYS ?> din ka free access milega. Full activation 24 ghante mein hoga. Koi issue? WhatsApp karo: <strong><a href="https://wa.me/<?= WHATSAPP_NO ?>" style="color:var(--muted)">+91 <?= WHATSAPP_NO ?></a></strong>
        </div>
      </div>
    </div>
  </div>
  <?php elseif($msg): ?>
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
      <div class="alert border-0 rounded-3" style="background:var(--green-l);color:var(--green)"><?= $msg ?></div>
    </div>
  </div>
  <?php endif; ?>
</div>

<script>
function validateUTR(input) {
  const val = input.value.trim();
  const errEl = document.getElementById('utrError');
  const helpEl = document.getElementById('utrHelp');
  if (val.length === 0) {
    errEl.style.display = 'none';
    helpEl.style.display = 'block';
    input.style.borderColor = '';
    return true;
  }
  if (!/^[A-Za-z0-9]{6,30}$/.test(val)) {
    errEl.textContent = val.length < 6
      ? 'UTR minimum 6 characters ka hona chahiye.'
      : 'UTR mein sirf letters aur numbers allowed hain (max 30).';
    errEl.style.display = 'block';
    helpEl.style.display = 'none';
    input.style.borderColor = 'var(--red)';
    return false;
  }
  errEl.style.display = 'none';
  helpEl.style.display = 'block';
  input.style.borderColor = 'var(--green)';
  return true;
}

function confirmSubmit() {
  const input = document.getElementById('utrInput');
 
}
</script>

<?php require_once 'includes/footer.php'; ?>