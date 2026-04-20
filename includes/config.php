<?php
ob_start();

// ============================================
// CrackBharti - Configuration
// ============================================
define('DB_HOST',       'localhost');
define('DB_USER',       'root');
define('DB_PASS',       '');
define('DB_NAME',       'crackbharti');
define('SITE_NAME',     'CrackBharti');
define('SITE_URL',      'http://localhost/crackbharti');
define('UPI_ID',        'yourname@upi');        // << apna UPI ID daalo
define('WHATSAPP_NO',   '919999999999');        // << apna WhatsApp number
define('PRICE_MONTHLY', 49);
define('FREE_QUESTIONS',10);
define('TRIAL_DAYS',    7);

// ============================================
// DB Connection (Singleton)
// ============================================
function getDB() {
    static $conn = null;
    if ($conn === null) {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        if ($conn->connect_error) {
            die("<div style='font-family:sans-serif;padding:30px;background:#fff0f0;border:2px solid red;margin:20px;border-radius:8px'>
                <h3>❌ Database Connection Error</h3>
                <p>" . $conn->connect_error . "</p>
                <p><b>Fix:</b> XAMPP mein MySQL start karo aur phpMyAdmin mein 'crackbharti' database banao.</p>
            </div>");
        }
        $conn->set_charset('utf8mb4');
    }
    return $conn;
}

// Session start
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ============================================
// Helper Functions
// ============================================
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isPaidUser() {
    if (!isLoggedIn()) return false;
    $db  = getDB();
    $id  = (int)$_SESSION['user_id'];
    $row = $db->query("SELECT is_active, expiry_date FROM users WHERE id=$id LIMIT 1")->fetch_assoc();
    if (!$row) return false;
    if ($row['is_active'] != 1) return false;
    if ($row['expiry_date'] === null) return true;
    return $row['expiry_date'] >= date('Y-m-d');
}

function isAdmin() {
    if (!isLoggedIn()) return false;
    $db  = getDB();
    $id  = (int)$_SESSION['user_id'];
    $row = $db->query("SELECT is_admin FROM users WHERE id=$id LIMIT 1")->fetch_assoc();
    return $row && $row['is_admin'] == 1;
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function sanitize($v) {
    return htmlspecialchars(strip_tags(trim((string)$v)), ENT_QUOTES, 'UTF-8');
}

function timeAgo($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)     return 'Hame abhi';
    if ($diff < 3600)   return floor($diff/60).' min pehle';
    if ($diff < 86400)  return floor($diff/3600).' ghante pehle';
    return floor($diff/86400).' din pehle';
}

function generateReferralCode($name) {
    return strtoupper(substr($name, 0, 3)) . rand(100, 999);
}

// Update streak logic
function updateStreak($userId) {
    $db  = getDB();
    $row = $db->query("SELECT last_active, streak_days FROM users WHERE id=$userId")->fetch_assoc();
    $today     = date('Y-m-d');
    $yesterday = date('Y-m-d', strtotime('-1 day'));
    if ($row['last_active'] === $today) return; // already updated today
    if ($row['last_active'] === $yesterday) {
        $db->query("UPDATE users SET streak_days=streak_days+1, last_active='$today' WHERE id=$userId");
    } else {
        $db->query("UPDATE users SET streak_days=1, last_active='$today' WHERE id=$userId");
    }
}