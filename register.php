<?php
$pageTitle = 'Register';
require_once 'includes/header.php';
if (isLoggedIn()) redirect('dashboard.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = sanitize($_POST['name'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $pass2 = $_POST['password2'] ?? '';
    $ref   = sanitize($_POST['ref'] ?? '');

    if (!$name || !$phone || !$pass) {
        $error = 'Name, phone aur password zaroori hai.';
    } elseif (strlen($pass) < 6) {
        $error = 'Password minimum 6 characters ka hona chahiye.';
    } elseif ($pass !== $pass2) {
        $error = 'Dono passwords match nahi kar rahe.';
    } else {
        $chk = $db->prepare("SELECT id FROM users WHERE phone=?");
        $chk->bind_param('s',$phone); $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $error = 'Yeh phone number already registered hai.';
        } else {
            $hash    = password_hash($pass, PASSWORD_DEFAULT);
            $refCode = generateReferralCode($name);
            $emailV  = $email ?: null;
            $stmt = $db->prepare("INSERT INTO users (name,phone,email,password,referral_code) VALUES (?,?,?,?,?)");
            $stmt->bind_param('sssss',$name,$phone,$emailV,$hash,$refCode);
            if ($stmt->execute()) {
                $newId = $db->insert_id;
                // Handle referral
                if ($ref) {
                    $refRow = $db->query("SELECT id FROM users WHERE referral_code='".sanitize($ref)."' LIMIT 1")->fetch_assoc();
                    if ($refRow) {
                        $refId = $refRow['id'];
                        $db->query("UPDATE users SET referred_by=$refId WHERE id=$newId");
                        // Give both 7 days free
                        
                        $db->query("INSERT INTO referrals (referrer_id, referred_id, reward_given) VALUES ($refId, $newId, 0)");
                    }
                }
                $_SESSION['user_id'] = $newId;
                $_SESSION['flash']   = ['msg'=>"Welcome $name! 🎉 Free practice shuru karo.",'type'=>'success'];
                redirect('dashboard.php');
            } else {
                $error = 'Registration fail ho gayi. Dobara try karo.';
            }
        }
    }
}
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="text-center mb-4">
        <div style="font-size:2.5rem">🎯</div>
        <h2 class="sec-title mt-2">Free Account Banao</h2>
        <p class="text-muted">Register karo aur <?= FREE_QUESTIONS ?> free questions practice karo</p>
      </div>
      <div class="cb-card p-4">
        <?php if ($error): ?>
          <div class="alert border-0 rounded-3 mb-3" style="background:var(--red-l);color:var(--red)"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
          <?php if (isset($_GET['ref'])): ?><input type="hidden" name="ref" value="<?= sanitize($_GET['ref']) ?>"><?php endif; ?>
          <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.88rem">Full Name *</label>
            <input type="text" name="name" class="form-control" placeholder="Jignesh Patel" value="<?= sanitize($_POST['name']??'') ?>" required style="border-radius:8px;padding:10px 14px">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.88rem">Mobile Number *</label>
            <div class="input-group">
              <span class="input-group-text" style="background:var(--gray);border-radius:8px 0 0 8px">+91</span>
              <input type="tel" name="phone" class="form-control" placeholder="98765 43210" value="<?= sanitize($_POST['phone']??'') ?>" required maxlength="10" style="border-radius:0 8px 8px 0;padding:10px 14px">
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.88rem">Email (optional)</label>
            <input type="email" name="email" class="form-control" placeholder="you@email.com" value="<?= sanitize($_POST['email']??'') ?>" style="border-radius:8px;padding:10px 14px">
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.88rem">Password *</label>
            <div class="input-group">
              <input type="password" name="password" id="p1" class="form-control" placeholder="Min 6 characters" required style="border-radius:8px 0 0 8px;padding:10px 14px">
              <button class="btn btn-outline-secondary" type="button" onclick="tp('p1','e1')" style="border-radius:0 8px 8px 0"><i class="bi bi-eye" id="e1"></i></button>
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold" style="font-size:.88rem">Confirm Password *</label>
            <input type="password" name="password2" class="form-control" placeholder="Dobara daalo" required style="border-radius:8px;padding:10px 14px">
          </div>
          <button type="submit" class="btn btn-saffron w-100 py-3" style="font-size:1rem"><i class="bi bi-rocket-takeoff me-2"></i>Free Account Banao</button>
        </form>
        <div class="text-center mt-3" style="font-size:.85rem;color:var(--muted)">
          Already account hai? <a href="login.php" style="color:var(--saffron);font-weight:600">Login karo</a>
        </div>
      </div>
      <div class="mt-3 p-3" style="background:var(--green-l);border-radius:var(--radius);border:1px solid #b7e4c7">
        <div style="font-size:.82rem;color:var(--green);font-weight:600;margin-bottom:5px">✅ Free mein milega:</div>
        <div style="font-size:.8rem;color:var(--green)">• <?= FREE_QUESTIONS ?> questions practice • Score + Rank • Leaderboard access • ₹<?= PRICE_MONTHLY ?>/month mein unlimited</div>
      </div>
    </div>
  </div>
</div>
<script>
function tp(id,ei){const i=document.getElementById(id),e=document.getElementById(ei);i.type=i.type==='password'?'text':'password';e.className=i.type==='password'?'bi bi-eye':'bi bi-eye-slash';}
</script>
<?php require_once 'includes/footer.php'; ?>