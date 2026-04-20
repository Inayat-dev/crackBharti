<?php
$pageTitle = 'Contact';
require_once 'includes/header.php';
?>
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-7">
      <div class="text-center mb-5">
        <div style="font-size:3rem">📞</div>
        <h2 class="sec-title mt-3">Humse Sampark Karo</h2>
        <p class="text-muted">Koi bhi sawaal ho — hum yahan hain!</p>
      </div>
      <div class="row g-4 mb-5">
        <div class="col-md-4 text-center">
          <div class="cb-card p-4">
            <i class="bi bi-whatsapp" style="font-size:2rem;color:#25D366"></i>
            <div style="font-weight:700;margin:10px 0 4px">WhatsApp</div>
            <a href="https://wa.me/<?= WHATSAPP_NO ?>" style="font-size:.85rem;color:var(--saffron)">Chat karo →</a>
          </div>
        </div>
        <div class="col-md-4 text-center">
          <div class="cb-card p-4">
            <i class="bi bi-envelope" style="font-size:2rem;color:var(--saffron)"></i>
            <div style="font-weight:700;margin:10px 0 4px">Email</div>
            <a href="mailto:admin@crackbharti.in" style="font-size:.85rem;color:var(--saffron)">admin@crackbharti.in</a>
          </div>
        </div>
        <div class="col-md-4 text-center">
          <div class="cb-card p-4">
            <i class="bi bi-telegram" style="font-size:2rem;color:#0088cc"></i>
            <div style="font-weight:700;margin:10px 0 4px">Telegram</div>
            <a href="#" style="font-size:.85rem;color:var(--saffron)">Join Channel →</a>
          </div>
        </div>
      </div>
      <div class="cb-card p-4" style="background:var(--green-l);border-color:#b7e4c7">
        <div style="font-size:1.5rem;margin-bottom:8px">⚡</div>
        <div style="font-weight:700;color:var(--green);margin-bottom:6px">Payment Issue?</div>
        <p style="font-size:.85rem;color:var(--green);line-height:1.7;margin:0">
          Agar payment submit kar di hai aur 24 ghante mein activate nahi hua, toh WhatsApp pe UTR number ke saath message karo. Turant resolve karenge!
        </p>
        <a href="https://wa.me/<?= WHATSAPP_NO ?>" class="btn btn-sm mt-3" style="background:var(--green);color:#fff;border-radius:20px"><i class="bi bi-whatsapp me-1"></i>WhatsApp karo</a>
      </div>
    </div>
  </div>
</div>
<?php require_once 'includes/footer.php'; ?>