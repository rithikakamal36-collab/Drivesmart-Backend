<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

$sql = "SELECT id, test_name, description, total_questions, duration_minutes, difficulty FROM tests_master";
$result = mysqli_query($conn, $sql);

$tests = [];
while ($row = mysqli_fetch_assoc($result)) {
    $tests[] = $row;
}

echo json_encode([
    "success" => true,
    "tests" => $tests
]);

mysqli_close($conn);
?>
