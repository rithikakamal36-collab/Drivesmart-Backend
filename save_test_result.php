<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

$email = trim($data['email'] ?? '');
$test_id = (int)($data['test_id'] ?? 0);
$score = (int)($data['score'] ?? -1);

if ($email === '' || $test_id === 0 || $score < 0) {
    echo json_encode(["success" => false, "message" => "Missing required fields"]);
    exit;
}

// Get total questions from master table
$q = mysqli_query($conn, "SELECT total_questions FROM tests_master WHERE id=$test_id");
if (mysqli_num_rows($q) === 0) {
    echo json_encode(["success" => false, "message" => "Invalid test ID"]);
    exit;
}
$row = mysqli_fetch_assoc($q);
$total_questions = $row['total_questions'];

$stmt = mysqli_prepare($conn, "INSERT INTO user_test_results (user_email, test_id, score, total_questions) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "siii", $email, $test_id, $score, $total_questions);
$ok = mysqli_stmt_execute($stmt);

if ($ok) {
    echo json_encode(["success" => true, "message" => "Test result saved"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to save test result"]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>
