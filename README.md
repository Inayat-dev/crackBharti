# 🎯 CrackBharti — Setup Guide

## Files jo mile hain:

```
crackbharti/
├── index.php          ← Homepage
├── register.php       ← User registration
├── login.php          ← Login page
├── logout.php         ← Logout
├── dashboard.php      ← User dashboard
├── quiz.php           ← Practice quiz
├── leaderboard.php    ← Leaderboard
├── pricing.php        ← Pricing + UPI payment
├── admin.php          ← Admin panel
├── database.sql       ← DB setup
├── includes/
│   ├── config.php     ← DB settings & helpers
│   ├── header.php     ← Navbar + CSS
│   └── footer.php     ← Footer + JS
└── api/
    └── save_result.php ← Quiz results save karne ka API
```

---

## Setup Steps:

### Step 1 — Hosting pe upload karo
- XAMPP, Hostinger, ya koi bhi PHP hosting pe upload karo
- Folder name: `crackbharti`

### Step 2 — Database banao
1. phpMyAdmin open karo
2. New database banao: `crackbharti`
3. `database.sql` file import karo
   - Isse saari tables aur dummy data automatically ban jaayenge

### Step 3 — Config update karo
`includes/config.php` file open karo aur yeh change karo:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');        // ← apna MySQL username
define('DB_PASS', '');            // ← apna MySQL password
define('DB_NAME', 'crackbharti');

define('SITE_URL', 'http://localhost/crackbharti'); // ← apni site ka URL
define('UPI_ID', 'yourname@upi'); // ← apna UPI ID
```

### Step 4 — Admin login
- URL: `/admin.php`
- Phone: admin ka woh phone jo DB mein daala ho
- Password: `admin123` (baad mein change karo!)

---

## Features:

✅ **Homepage** — Hero section, leaderboard preview, countdown timer, topic grid
✅ **Register/Login** — Phone number based, secure password hashing
✅ **Quiz** — Random questions, topic filter, timer, instant result, explanation
✅ **Leaderboard** — Real + dummy users, podium, rank display
✅ **Pricing** — Free vs Pro plan, UPI payment submission
✅ **Dashboard** — Stats, recent tests, quick practice links
✅ **Admin** — Pending payments approve, questions add karo
✅ **Paywall** — Free users ko 10 questions ke baad upgrade prompt

---

## Apna UPI Payment Flow:

1. User pricing page pe jaata hai
2. UPI ID copy karta hai, payment karta hai
3. UTR number submit karta hai
4. Admin panel mein tumhe notification dikhti hai
5. Tum "Approve" karo → user ka account 1 month ke liye activate

---

## Questions aur kaise add karein:

**Admin panel se:** Admin → "Naya Question Add Karo" form

**AI se bulk generate karo:** Claude ya ChatGPT ko yeh prompt do:
```
Generate 20 MCQ questions for GPSC exam.
Topic: Gujarat History
Format: JSON array with question, options (["A)...", "B)...", "C)...", "D)..."]), correct (A/B/C/D), explanation
```

---

## WhatsApp pe share karne wala link:
```
🎯 CrackBharti - Free GPSC Mock Test!
Gujarat no.1 exam preparation platform.
10 FREE questions practice karo aaj!
👉 [Your website URL]
```

Made with ❤️ for Gujarat
