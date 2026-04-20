<?php
require_once '../includes/config.php';
header('Content-Type: application/json');
if (!isLoggedIn()) { echo json_encode(['status'=>'skip']); exit; }

$data = json_decode(file_get_contents('php://input'), true);
if (!$data)  { echo json_encode(['status'=>'error']); exit; }

$db      = getDB();
$uid     = (int)$_SESSION['user_id'];
$topic   = $db->real_escape_string($data['topic'] ?? 'Mixed');
$score   = (int)($data['score'] ?? 0);
$total   = (int)($data['total'] ?? 0);
$time    = (int)($data['time'] ?? 0);
$correct = (int)($data['score'] ?? 0);
$wrong   = $total - $correct;
$pct     = $total > 0 ? round($score/$total*100, 2) : 0;

// Save attempt
$stmt = $db->prepare("INSERT INTO test_attempts (user_id,score,total_questions,correct_count,wrong_count,time_taken,topic,percentage) VALUES (?,?,?,?,?,?,?,?)");
$stmt->bind_param('iiiiiisd', $uid,$score,$total,$correct,$wrong,$time,$topic,$pct);
$stmt->execute();
$attemptId = $db->insert_id;

// Save individual answers
if (!empty($data['answers'])) {
    $as = $db->prepare("INSERT INTO test_answers (attempt_id,question_id,user_answer,is_correct) VALUES (?,?,?,?)");
    foreach ($data['answers'] as $a) {
        $qid = (int)$a['qid'];
        $ans = $db->real_escape_string($a['selected']);
        $ok  = $a['isCorrect'] ? 1 : 0;
        $as->bind_param('issi', $attemptId, $qid, $ans, $ok);
        $as->execute();
    }
}

// Update user stats
$db->query("UPDATE users SET total_score=total_score+$score, tests_taken=tests_taken+1 WHERE id=$uid");

// Calculate rank
$newScore = $db->query("SELECT total_score FROM users WHERE id=$uid")->fetch_assoc()['total_score'];
$rankRow  = $db->query("SELECT COUNT(*)+1 AS r FROM users WHERE total_score>$newScore AND (is_active=1 OR is_dummy=1)")->fetch_assoc();
$rank     = $rankRow['r'];

echo json_encode(['status'=>'ok','attempt_id'=>$attemptId,'rank'=>$rank,'score'=>$score,'total'=>$total]);