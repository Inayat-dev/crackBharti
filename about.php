<?php
$pageTitle = 'About Us';
require_once 'includes/header.php';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="text-center mb-5">
        <div style="font-size:3rem">🎯</div>
        <h2 class="sec-title mt-3">CrackBharti ke baare mein</h2>
        <p class="text-muted">Gujarat ka No.1 Government Exam Preparation Platform</p>
      </div>
      <div class="cb-card p-5 mb-4">
        <h5 class="sec-title mb-3">Hamara Mission</h5>
        <p style="line-height:1.8;color:var(--muted)">CrackBharti ka uddeshya hai Gujarat ke har student tak quality exam preparation pahunchana — affordable price par. Hum believe karte hain ki ek accha mock test platform kisi bhi student ki success mein important role play karta hai.</p>
        <hr>
        <h5 class="sec-title mb-3">Kya milega yahan?</h5>
        <div class="row g-3">
          <?php foreach([
            ['🏛️','GPSC Questions','Class 1/2 Officer exam ke liye curated questions'],
            ['🚔','Police Bharti','Constable aur PSI exam preparation'],
            ['⚖️','IPC / Legal','Important sections easy language mein'],
            ['📜','Constitution','Indian polity aur fundamental rights'],
            ['🌍','Gujarat GK','History, geography, current affairs'],
            ['🧠','Reasoning','Logical thinking aur problem solving'],
          ] as $f): ?>
          <div class="col-md-6">
            <div class="d-flex gap-3 p-3" style="background:var(--gray);border-radius:var(--radius-sm)">
              <span style="font-size:1.5rem"><?= $f[0] ?></span>
              <div><div style="font-weight:600;font-size:.9rem"><?= $f[1] ?></div><div style="font-size:.8rem;color:var(--muted)"><?= $f[2] ?></div></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="text-center">
        <a href="register.php" class="btn btn-saffron btn-lg px-5"><i class="bi bi-rocket-takeoff me-2"></i>Free mein shuru karo</a>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>