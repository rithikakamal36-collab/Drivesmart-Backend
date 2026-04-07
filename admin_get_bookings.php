<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "config.php";

$query = "SELECT 
            b.id,
            b.user_name,
            u.phone,
            b.booking_date,
            b.booking_time,
            b.status
          FROM bookings b
          LEFT JOIN users u ON b.user_email = u.email
          ORDER BY b.booking_date ASC";

$result = mysqli_query($conn, $query);

$bookings = [];

while ($row = mysqli_fetch_assoc($result)) {
    $bookings[] = $row;
}

echo json_encode([
    "success" => true,
    "bookings" => $bookings
]);

mysqli_close($conn);
