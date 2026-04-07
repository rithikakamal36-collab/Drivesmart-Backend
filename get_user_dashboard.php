<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config.php";

// Accept either GET or POST param
$user_id = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = isset($data['user_id']) ? intval($data['user_id']) : null;
} else {
    $user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
}

if (!$user_id) {
    echo json_encode(["success" => false, "message" => "user_id required"]);
    exit;
}

// --- Fetch user profile ---
$profile = null;
$stmt = mysqli_prepare($conn, "SELECT id, name, email, phone, created_at FROM users WHERE id = ? LIMIT 1");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $profile = mysqli_fetch_assoc($res);
    mysqli_stmt_close($stmt);
}

if (!$profile) {
    echo json_encode(["success" => false, "message" => "User not found"]);
    exit;
}

// --- Fetch bookings ---
$bookings = [];
$stmt = mysqli_prepare($conn, "SELECT id, slot_time, status, created_at FROM bookings WHERE user_id = ? ORDER BY slot_time DESC LIMIT 50");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $bookings[] = $row;
    }
    mysqli_stmt_close($stmt);
}

// --- Fetch tests / scores ---
$tests = [];
$stmt = mysqli_prepare($conn, "SELECT id, test_date, score FROM tests WHERE user_id = ? ORDER BY test_date DESC LIMIT 20");
if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($res)) {
        $tests[] = $row;
    }
    mysqli_stmt_close($stmt);
}

// --- Build basic stats ---
$stats = [
    "total_bookings" => count($bookings),
    "total_tests" => count($tests),
    "average_score" => null
];
if (count($tests) > 0) {
    $sum = 0;
    foreach ($tests as $t) $sum += floatval($t['score']);
    $stats['average_score'] = round($sum / count($tests), 2);
}

mysqli_close($conn);

echo json_encode([
    "success" => true,
    "message" => "Dashboard fetched",
    "user" => $profile,
    "bookings" => $bookings,
    "tests" => $tests,
    "stats" => $stats
]);