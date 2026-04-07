<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

$test_id = isset($_GET['test_id']) ? intval($_GET['test_id']) : 0;

if ($test_id <= 0) {
    echo json_encode(["success" => false, "message" => "Invalid test ID"]);
    exit;
}

$sql = "SELECT id, question AS question_text, option_a, option_b, option_c, option_d, correct_option FROM questions WHERE test_id = ? ORDER BY RAND()";
$stmt = mysqli_prepare($conn, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $test_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $questions = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $questions[] = $row;
    }

    echo json_encode([
        "success" => true,
        "questions" => $questions
    ]);

    mysqli_stmt_close($stmt);
} else {
    echo json_encode(["success" => false, "message" => "Database error"]);
}

mysqli_close($conn);
?>
