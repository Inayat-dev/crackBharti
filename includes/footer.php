<footer class="cb-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="baloo fw-bold fs-4 text-white mb-2">Crack<span style="color:var(--saffron)">Bharti</span> 🎯</div>
        <p style="font-size:.85rem;opacity:.7;line-height:1.7">Gujarat na government exams ke liye no.1 practice platform. GPSC, Police Bharti, TET, TAT — sab ek jagah.</p>
      </div>
      <div class="col-md-2">
        <div class="fw-600 text-white mb-2" style="font-size:.9rem">Exams</div>
        <div class="d-flex flex-column gap-2" style="font-size:.82rem">
          <a href="quiz.php?topic=Gujarat+GK">Gujarat GK</a>
          <a href="quiz.php?topic=Police+Rules">Police Bharti</a>
          <a href="quiz.php?topic=Constitution">Constitution</a>
          <a href="quiz.php?topic=Legal">IPC / Legal</a>
        </div>
      </div>
      <div class="col-md-2">
        <div class="fw-600 text-white mb-2" style="font-size:.9rem">Links</div>
        <div class="d-flex flex-column gap-2" style="font-size:.82rem">
          <a href="leaderboard.php">Leaderboard</a>
          <a href="pricing.php">Pricing</a>
          <a href="about.php">About</a>
          <a href="contact.php">Contact</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="fw-600 text-white mb-2" style="font-size:.9rem">Sampark</div>
        <div class="d-flex flex-column gap-2" style="font-size:.82rem">
          <a href="https://wa.me/<?= WHATSAPP_NO ?>"><i class="bi bi-whatsapp me-2" style="color:#25D366"></i>WhatsApp Support</a>
          <span><i class="bi bi-envelope me-2" style="color:var(--saffron)"></i>admin@crackbharti.in</span>
          <span><i class="bi bi-geo-alt me-2" style="color:var(--saffron)"></i>Gujarat, India</span>
        </div>
        <div class="mt-3 d-flex gap-3">
          <a href="https://wa.me/<?= WHATSAPP_NO ?>" style="color:#fff;font-size:1.3rem"><i class="bi bi-whatsapp"></i></a>
          <a href="#" style="color:#fff;font-size:1.3rem"><i class="bi bi-telegram"></i></a>
          <a href="#" style="color:#fff;font-size:1.3rem"><i class="bi bi-youtube"></i></a>
        </div>
      </div>
    </div>
    <hr style="border-color:rgba(255,255,255,.1);margin:20px 0 14px">
    <div class="d-flex flex-wrap justify-content-between" style="font-size:.77rem;opacity:.45">
      <span>© 2025 CrackBharti. All rights reserved.</span>
      <span>Made with ❤️ for Gujarat</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showToast(msg, type='success') {
  const icons={success:'bi-check-circle-fill',danger:'bi-x-circle-fill',warning:'bi-exclamation-triangle-fill',info:'bi-info-circle-fill'};
  const colors={success:'#138A36',danger:'#C0392B',warning:'#F4A200',info:'#185FA5'};
  const id='t'+Date.now();
  document.getElementById('toastBox').insertAdjacentHTML('beforeend',
    `<div id="${id}" class="toast show align-items-center border-0 mb-2" style="background:${colors[type]};color:#fff;border-radius:10px;min-width:260px">
      <div class="d-flex"><div class="toast-body fw-semibold" style="font-size:.87rem"><i class="bi ${icons[type]} me-2"></i>${msg}</div>
      <button class="btn-close btn-close-white me-2 m-auto" onclick="this.closest('.toast').remove()"></button></div>
    </div>`);
  setTimeout(()=>{const e=document.getElementById(id);if(e)e.remove();},3500);
}
<?php if(isset($_SESSION['flash'])){
  $f=$_SESSION['flash'];
  echo "showToast(".json_encode($f['msg']).",".json_encode($f['type']).");";
  unset($_SESSION['flash']);
} ?>
</script>
</body></html>