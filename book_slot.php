<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config.php";

// Read JSON body
$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

// Expected keys: name, email, date (YYYY-MM-DD), time (e.g. "10:00 AM"), instructor, vehicle
$name       = trim($data['name'] ?? '');
$email      = trim($data['email'] ?? '');
$date       = trim($data['date'] ?? '');      // YYYY-MM-DD
$time       = trim($data['time'] ?? '');      // "10:00 AM"
$instructor = trim($data['instructor'] ?? '');
$vehicle    = trim($data['vehicle'] ?? '');

// Basic validation
if ($name === '' || $email === '' || $date === '' || $time === '' || $instructor === '' || $vehicle === '') {
    echo json_encode(["success" => false, "message" => "All fields required"]);
    exit;
}

// Validate date format (simple check)
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    echo json_encode(["success" => false, "message" => "Date must be YYYY-MM-DD"]);
    exit;
}

// Optional: limit time string length
if (strlen($time) > 20) {
    echo json_encode(["success" => false, "message" => "Invalid time value"]);
    exit;
}

// Check for conflicting booking (same instructor, date and time)
$checkStmt = mysqli_prepare($conn, "SELECT id FROM bookings WHERE booking_date = ? AND booking_time = ? AND instructor = ? LIMIT 1");
if (!$checkStmt) {
    echo json_encode(["success" => false, "message" => "Server error"]);
    exit;
}
mysqli_stmt_bind_param($checkStmt, "sss", $date, $time, $instructor);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_store_result($checkStmt);
if (mysqli_stmt_num_rows($checkStmt) > 0) {
    mysqli_stmt_close($checkStmt);
    echo json_encode(["success" => false, "message" => "Selected time slot is already booked for this instructor"]);
    exit;
}
mysqli_stmt_close($checkStmt);

// Insert booking
$insStmt = mysqli_prepare($conn, "INSERT INTO bookings (user_name, user_email, booking_date, booking_time, instructor, vehicle) VALUES (?, ?, ?, ?, ?, ?)");
if (!$insStmt) {
    echo json_encode(["success" => false, "message" => "Server error"]);
    exit;
}
mysqli_stmt_bind_param($insStmt, "ssssss", $name, $email, $date, $time, $instructor, $vehicle);
$ok = mysqli_stmt_execute($insStmt);
if ($ok) {
    $bookingId = mysqli_insert_id($conn);
    echo json_encode([
        "success" => true,
        "message" => "Booking confirmed",
        "booking_id" => $bookingId,
        "booking" => [
            "name" => $name,
            "email" => $email,
            "date" => $date,
            "time" => $time,
            "instructor" => $instructor,
            "vehicle" => $vehicle
        ]
    ]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to create booking"]);
}
mysqli_stmt_close($insStmt);
mysqli_close($conn);
