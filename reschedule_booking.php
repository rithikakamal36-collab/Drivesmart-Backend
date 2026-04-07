<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);
$booking_id = (int)($data['booking_id'] ?? 0);
$email = trim($data['email'] ?? '');
$new_date = trim($data['new_date'] ?? ''); // expected YYYY-MM-DD
$new_time = trim($data['new_time'] ?? '');
$new_instructor = trim($data['instructor'] ?? '');

if ($booking_id <= 0 || $email === '' || $new_date === '' || $new_time === '' || $new_instructor === '') {
    echo json_encode(["success" => false, "message" => "booking_id,email,new_date,new_time,instructor are required"]);
    exit;
}

// validate date simple pattern
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $new_date)) {
    echo json_encode(["success" => false, "message" => "Invalid date format, must be YYYY-MM-DD"]);
    exit;
}

// ensure booking belongs to user
$check = mysqli_prepare($conn, "SELECT id FROM bookings WHERE id = ? AND user_email = ? LIMIT 1");
mysqli_stmt_bind_param($check, "is", $booking_id, $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);
if (mysqli_stmt_num_rows($check) === 0) {
    echo json_encode(["success" => false, "message" => "Booking not found"]);
    mysqli_stmt_close($check);
    exit;
}
mysqli_stmt_close($check);

// check conflict (same instructor, date, time) excluding this booking
$conf = mysqli_prepare($conn, "SELECT id FROM bookings WHERE booking_date = ? AND booking_time = ? AND instructor = ? AND id != ? LIMIT 1");
mysqli_stmt_bind_param($conf, "sssi", $new_date, $new_time, $new_instructor, $booking_id);
mysqli_stmt_execute($conf);
mysqli_stmt_store_result($conf);
if (mysqli_stmt_num_rows($conf) > 0) {
    mysqli_stmt_close($conf);
    echo json_encode(["success" => false, "message" => "Selected new slot is already booked"]);
    exit;
}
mysqli_stmt_close($conf);

// perform update
$upd = mysqli_prepare($conn, "UPDATE bookings SET booking_date = ?, booking_time = ?, instructor = ? WHERE id = ? AND user_email = ?");
mysqli_stmt_bind_param($upd, "sssis", $new_date, $new_time, $new_instructor, $booking_id, $email);
$ok = mysqli_stmt_execute($upd);
mysqli_stmt_close($upd);
mysqli_close($conn);

if ($ok) echo json_encode(["success" => true, "message" => "Booking rescheduled"]);
else echo json_encode(["success" => false, "message" => "Failed to reschedule"]);
