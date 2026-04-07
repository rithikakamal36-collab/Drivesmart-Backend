<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

$email = $_GET['email'] ?? '';

if ($email === '') {
    echo json_encode(["success" => false, "message" => "Email required"]);
    exit;
}

// Total completed
$q1 = mysqli_query($conn, "SELECT COUNT(*) AS completed FROM user_test_results WHERE user_email='$email'");
$completed = mysqli_fetch_assoc($q1)['completed'];

// Average score (percentage)
$q2 = mysqli_query($conn, "SELECT AVG((score / total_questions) * 100) AS avg_score FROM user_test_results WHERE user_email='$email'");
$avg = mysqli_fetch_assoc($q2)['avg_score'];
if ($avg === null) $avg = 0;

// Tests this week
$q3 = mysqli_query($conn,
    "SELECT COUNT(*) AS this_week 
     FROM user_test_results 
     WHERE user_email='$email'
       AND YEARWEEK(taken_at) = YEARWEEK(NOW())");

$thisWeek = mysqli_fetch_assoc($q3)['this_week'];

echo json_encode([
    "success" => true,
    "completed" => (int)$completed,
    "average_score" => round($avg, 2),
    "this_week" => (int)$thisWeek
]);

mysqli_close($conn);
?>
