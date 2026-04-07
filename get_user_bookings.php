<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

// GET params: email (required), status (optional: upcoming/completed/cancelled/all)
$email = trim($_GET['email'] ?? '');
$status = trim($_GET['status'] ?? 'upcoming');

if ($email === '') {
    echo json_encode(["success" => false, "message" => "Email required"]);
    exit;
}

// Build query
if ($status === 'all') {
    $stmt = mysqli_prepare($conn, "SELECT id, user_name, user_email, booking_date, booking_time, instructor, vehicle, status, created_at FROM bookings WHERE user_email = ? ORDER BY booking_date DESC, booking_time DESC");
    mysqli_stmt_bind_param($stmt, "s", $email);
} else {
    $stmt = mysqli_prepare($conn, "SELECT id, user_name, user_email, booking_date, booking_time, instructor, vehicle, status, created_at FROM bookings WHERE user_email = ? AND status = ? ORDER BY booking_date DESC, booking_time DESC");
    mysqli_stmt_bind_param($stmt, "ss", $email, $status);
}

if (!mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => false, "message" => "Server error"]);
    exit;
}

$res = mysqli_stmt_get_result($stmt);
$bookings = [];
while ($row = mysqli_fetch_assoc($res)) {
    // format date as ISO for the app if you like
    $row['booking_date'] = date('Y-m-d', strtotime($row['booking_date']));
    $bookings[] = $row;
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

echo json_encode(["success" => true, "count" => count($bookings), "bookings" => $bookings]);
