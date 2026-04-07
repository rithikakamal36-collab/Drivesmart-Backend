<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);
$booking_id = (int)($data['booking_id'] ?? 0);
$email = trim($data['email'] ?? '');

if ($booking_id <= 0 || $email === '') {
    echo json_encode(["success" => false, "message" => "booking_id and email required"]);
    exit;
}

// Ensure booking belongs to user and not already cancelled
$check = mysqli_prepare($conn, "SELECT status FROM bookings WHERE id = ? AND user_email = ? LIMIT 1");
mysqli_stmt_bind_param($check, "is", $booking_id, $email);
mysqli_stmt_execute($check);
$res = mysqli_stmt_get_result($check);
if (!$row = mysqli_fetch_assoc($res)) {
    echo json_encode(["success" => false, "message" => "Booking not found"]);
    mysqli_stmt_close($check);
    exit;
}
if ($row['status'] === 'cancelled') {
    echo json_encode(["success" => false, "message" => "Booking already cancelled"]);
    mysqli_stmt_close($check);
    exit;
}
mysqli_stmt_close($check);

// Update status
$upd = mysqli_prepare($conn, "UPDATE bookings SET status = 'cancelled' WHERE id = ? AND user_email = ?");
mysqli_stmt_bind_param($upd, "is", $booking_id, $email);
$ok = mysqli_stmt_execute($upd);
mysqli_stmt_close($upd);
mysqli_close($conn);

if ($ok) echo json_encode(["success" => true, "message" => "Booking cancelled"]);
else echo json_encode(["success" => false, "message" => "Failed to cancel booking"]);
