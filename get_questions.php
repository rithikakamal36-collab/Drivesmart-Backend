<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

$query = "SELECT id, question, option1, option2, option3, option4, correct_option FROM questions";
$result = mysqli_query($conn, $query);

if (!$result) {
    echo json_encode([
        "success" => false,
        "message" => "Failed to fetch questions"
    ]);
    exit;
}

$questions = [];

while ($row = mysqli_fetch_assoc($result)) {
    $questions[] = $row;
}

echo json_encode([
    "success" => true,
    "total" => count($questions),
    "questions" => $questions
]);

mysqli_close($conn);
