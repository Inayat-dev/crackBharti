<?php
$pageTitle = 'Referral Program';
require_once 'includes/header.php';
if (!isLoggedIn()) redirect('login.php');

$db  = getDB();
$uid = (int)$_SESSION['user_id'];

// Fetch current user
$user = $db->query("SELECT name, referral_code, expiry_date, is_active FROM users WHERE id=$uid LIMIT 1")->fetch_assoc();

// Generate referral code if missing (shouldn't happen but safety net)
if (empty($user['referral_code'])) {
    $code = generateReferralCode($user['name']);
    $db->query("UPDATE users SET referral_code='$code' WHERE id=$uid");
    $user['referral_code'] = $code;
}

$refCode = $user['referral_code'];
$refLink = SITE_URL . '/register.php?ref=' . urlencode($refCode);

// Fetch all referrals made by this user
$refs = $db->query(
    "SELECT u.name, u.created_at, r.reward_given, u.is_active, u.expiry_date
     FROM referrals r
     JOIN users u ON r.referred_id = u.id
     WHERE r.referrer_id = $uid
     ORDER BY r.created_at DESC"
);
$totalRefs    = $refs->num_rows;
$rewardedRefs = (int)$db->query("SELECT COUNT(*) FROM referrals WHERE referrer_id=$uid AND reward_given=1")->fetch_row()[0];

// Current user's subscription status
$isPaidNow = isPaidUser();
?>

<div class="container py-5">
  <div class="text-center mb-5">
    <div style="font-size:3rem">🎁</div>
    <h2 class="sec-title mt-2">Referral Program</h2>
    <p class="text-muted">Dosto ko invite karo — dono ko <strong><?= TRIAL_DAYS ?> din FREE PRO</strong> milega!</p>
  </div>

  <!-- How it works -->
  <div class="row justify-content-center mb-5">
    <div class="col-lg-9">
      <div class="cb-card p-4">
        <h5 class="sec-title mb-4 text-center">Kaise Kaam Karta Hai? 🤔</h5>
        <div class="row g-3 text-center">
          <div class="col-md-4">
            <div style="background:var(--saffron-l);border-radius:var(--radius);padding:20px;">
              <div style="font-size:2rem">🔗</div>
              <div style="font-weight:700;margin:8px 0;font-size:.92rem">Step 1</div>
              <div style="font-size:.83rem;color:var(--muted)">Apna referral link dosto ke saath share karo</div>
            </div>
          </div>
          <div class="col-md-4">
            <div style="background:var(--green-l);border-radius:var(--radius);padding:20px;">
              <div style="font-size:2rem">📝</div>
              <div style="font-weight:700;margin:8px 0;font-size:.92rem">Step 2</div>
              <div style="font-size:.83rem;color:var(--muted)">Dost teri link se register kare</div>
            </div>
          </div>
          <div class="col-md-4">
            <div style="background:var(--gold-l);border-radius:var(--radius);padding:20px;">
              <div style="font-size:2rem">🎉</div>
              <div style="font-weight:700;margin:8px 0;font-size:.92rem">Step 3</div>
              <div style="font-size:.83rem;color:var(--muted)">Dono ko <strong><?= TRIAL_DAYS ?> din FREE PRO</strong> milega!</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row justify-content-center g-4 mb-5">

    <!-- Stats -->
    <div class="col-lg-4 col-md-5">
      <div class="cb-card p-4 h-100">
        <h6 class="sec-title mb-3">Tera Stats 📊</h6>
        <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom:1px solid var(--gray)">
          <span style="font-size:.88rem;color:var(--muted)">Total Referrals</span>
          <span style="font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.4rem;color:var(--navy)"><?= $totalRefs ?></span>
        </div>
        <div class="d-flex justify-content-between align-items-center py-3" style="border-bottom:1px solid var(--gray)">
          <span style="font-size:.88rem;color:var(--muted)">Reward Mila</span>
          <span style="font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.4rem;color:var(--green)"><?= $rewardedRefs ?></span>
        </div>
        <div class="d-flex justify-content-between align-items-center py-3">
          <span style="font-size:.88rem;color:var(--muted)">Free Days Earned</span>
          <span style="font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.4rem;color:var(--saffron)"><?= $rewardedRefs * TRIAL_DAYS ?> din</span>
        </div>
        <?php if ($isPaidNow && $user['expiry_date']): ?>
        <div class="mt-3 p-3" style="background:var(--green-l);border-radius:8px;font-size:.8rem;color:var(--green)">
          ✅ Tera plan active hai — expire: <strong><?= date('d M Y', strtotime($user['expiry_date'])) ?></strong>
        </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Share Box -->
    <div class="col-lg-5 col-md-7">
      <div class="cb-card p-4 h-100">
        <h6 class="sec-title mb-3">Tera Referral Link 🔗</h6>

        <!-- Referral Code -->
        <div class="mb-3">
          <label style="font-size:.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px">Tera Code</label>
          <div class="d-flex align-items-center gap-2 mt-1">
            <div style="flex:1;background:var(--saffron-l);border:2px dashed var(--saffron);border-radius:8px;padding:10px 14px;font-family:'Baloo 2',sans-serif;font-weight:800;font-size:1.3rem;color:var(--navy);letter-spacing:2px">
              <?= htmlspecialchars($refCode) ?>
            </div>
            <button onclick="navigator.clipboard.writeText('<?= htmlspecialchars($refCode) ?>').then(()=>showToast('Code copy ho gaya!','success'))"
              class="btn btn-outline-saffron" style="white-space:nowrap">
              <i class="bi bi-clipboard"></i>
            </button>
          </div>
        </div>

        <!-- Full Link -->
        <div class="mb-4">
          <label style="font-size:.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px">Referral Link</label>
          <div class="input-group mt-1">
            <input type="text" id="refLinkInput" class="form-control" value="<?= htmlspecialchars($refLink) ?>"
              readonly style="font-size:.78rem;border-radius:8px 0 0 8px;background:var(--gray)">
            <button class="btn btn-saffron" onclick="copyLink()" style="border-radius:0 8px 8px 0">
              <i class="bi bi-clipboard me-1"></i>Copy
            </button>
          </div>
        </div>

        <!-- Share Buttons -->
        <div>
          <div style="font-size:.75rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Share Karo</div>
          <div class="d-flex gap-2 flex-wrap">
            <a href="https://wa.me/?text=<?= urlencode('CrackBharti pe free register karo aur Gujarat Police exam ki taiyari karo! Mera code use karo: ' . $refCode . ' — link: ' . $refLink) ?>"
               target="_blank" class="btn btn-sm" style="background:#25D366;color:#fff;border-radius:8px">
              <i class="bi bi-whatsapp me-1"></i>WhatsApp
            </a>
            <a href="https://t.me/share/url?url=<?= urlencode($refLink) ?>&text=<?= urlencode('CrackBharti pe free register karo! Code: ' . $refCode) ?>"
               target="_blank" class="btn btn-sm" style="background:#0088cc;color:#fff;border-radius:8px">
              <i class="bi bi-telegram me-1"></i>Telegram
            </a>
            <button onclick="shareNative()" class="btn btn-sm btn-outline-saffron">
              <i class="bi bi-share me-1"></i>Share
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Referral History -->
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="cb-card p-4">
        <h6 class="sec-title mb-3">Referral History 📋</h6>
        <?php if ($totalRefs === 0): ?>
          <div class="text-center py-4" style="color:var(--muted)">
            <div style="font-size:2.5rem">😴</div>
            <div class="mt-2" style="font-size:.88rem">Abhi tak kisi ko refer nahi kiya. Dosto ko link bhejo!</div>
          </div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover" style="font-size:.85rem">
              <thead>
                <tr style="color:var(--muted)">
                  <th>Naam</th>
                  <th>Register Date</th>
                  <th>Status</th>
                  <th>Reward</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($r = $refs->fetch_assoc()): ?>
                <tr>
                  <td><strong><?= htmlspecialchars($r['name']) ?></strong></td>
                  <td style="color:var(--muted)"><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                  <td>
                    <?php if ($r['is_active'] && $r['expiry_date'] >= date('Y-m-d')): ?>
                      <span class="badge" style="background:var(--green-l);color:var(--green)">✅ Active</span>
                    <?php else: ?>
                      <span class="badge" style="background:var(--gray);color:var(--muted)">Inactive</span>
                    <?php endif; ?>
                  </td>
                  <td>
                    <?php if ($r['reward_given']): ?>
                      <span style="color:var(--green);font-weight:700">🎁 <?= TRIAL_DAYS ?> din diya</span>
                    <?php else: ?>
                      <span style="color:var(--muted)">—</span>
                    <?php endif; ?>
                  </td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Terms -->
  <div class="row justify-content-center mt-4">
    <div class="col-lg-9">
      <div class="p-3" style="background:var(--gray);border-radius:var(--radius);font-size:.78rem;color:var(--muted);line-height:1.8">
        <strong>📌 Terms:</strong>
        Refer karo aur dono ko <?= TRIAL_DAYS ?> din free PRO milega. •
        Ek referral se sirf ek baar reward milega. •
        Reward tabhi milega jab dost teri link se register kare. •
        Existing users ke liye referral apply nahi hota. •
        Koi issue ho? WhatsApp karo: <a href="https://wa.me/<?= WHATSAPP_NO ?>" style="color:var(--muted)">+91 <?= WHATSAPP_NO ?></a>
      </div>
    </div>
  </div>

</div>

<script>
function copyLink() {
  const inp = document.getElementById('refLinkInput');
  inp.select();
  navigator.clipboard.writeText(inp.value).then(() => showToast('Link copy ho gaya! 🎉', 'success'));
}

function shareNative() {
  if (navigator.share) {
    navigator.share({
      title: 'CrackBharti - Gujarat Exam Prep',
      text: 'Free register karo aur Gujarat Police exam ki taiyari karo! Mera code use karo: <?= $refCode ?>',
      url: '<?= $refLink ?>'
    });
  } else {
    copyLink();
  }
}
</script>

<?php require_once 'includes/footer.php'; ?>