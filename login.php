<?php
$pageTitle = 'Login';
require_once 'includes/header.php';
if (isLoggedIn()) redirect('dashboard.php');
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = sanitize($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    if (!$phone || !$pass) {
        $error = 'Phone aur password dono daalo.';
    } else {
        $stmt = $db->prepare("SELECT * FROM users WHERE phone=? AND is_dummy=0 LIMIT 1");
        $stmt->bind_param('s',$phone); $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        if ($user && password_verify($pass, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['flash']   = ['msg'=>"Welcome back, {$user['name']}! 👋",'type'=>'success'];
            redirect('dashboard.php');
        } else {
            $error = 'Phone number ya password galat hai.';
        }
    }
}
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="text-center mb-4">
        <div style="font-size:2.5rem">👋</div>
        <h2 class="sec-title mt-2">Welcome Back</h2>
        <p class="text-muted">Login karo aur practice shuru karo</p>
      </div>
      <div class="cb-card p-4">
        <?php if ($error): ?>
          <div class="alert border-0 rounded-3 mb-3" style="background:var(--red-l);color:var(--red)"><i class="bi bi-exclamation-circle me-2"></i><?= $error ?></div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg']==='logout'): ?>
          <div class="alert border-0 rounded-3 mb-3" style="background:var(--green-l);color:var(--green)"><i class="bi bi-check-circle me-2"></i>Aap logout ho gaye!</div>
        <?php endif; ?>
        <form method="POST">
          <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:.88rem">Mobile Number</label>
            <div class="input-group">
              <span class="input-group-text" style="background:var(--gray);border-radius:8px 0 0 8px">+91</span>
              <input type="tel" name="phone" class="form-control" placeholder="98765 43210" value="<?= sanitize($_POST['phone']??'') ?>" required style="border-radius:0 8px 8px 0;padding:10px 14px">
            </div>
          </div>
          <div class="mb-4">
            <label class="form-label fw-semibold" style="font-size:.88rem">Password</label>
            <div class="input-group">
              <input type="password" name="password" id="p1" class="form-control" placeholder="Password" required style="border-radius:8px 0 0 8px;padding:10px 14px">
              <button class="btn btn-outline-secondary" type="button" onclick="tp('p1','e1')" style="border-radius:0 8px 8px 0"><i class="bi bi-eye" id="e1"></i></button>
            </div>
          </div>
          <button type="submit" class="btn btn-saffron w-100 py-3" style="font-size:1rem"><i class="bi bi-box-arrow-in-right me-2"></i>Login Karo</button>
        </form>
        <div class="text-center mt-3" style="font-size:.85rem;color:var(--muted)">
          Naya account? <a href="register.php" style="color:var(--saffron);font-weight:600">Register karo — FREE</a>
        </div>
      </div>
    </div>
  </div>
</div>
<script>function tp(id,ei){const i=document.getElementById(id),e=document.getElementById(ei);i.type=i.type==='password'?'text':'password';e.className=i.type==='password'?'bi bi-eye':'bi bi-eye-slash';}</script>
<?php require_once 'includes/footer.php'; ?>