<?php
header("Content-Type: application/json");
require_once "config.php";

$email = $_GET['email'] ?? '';
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($email === '' && $user_id === 0) {
    echo json_encode(["success" => false, "message" => "Email or user_id required"]);
    exit;
}

if ($user_id > 0) {
    $id = $user_id; // integer safe
    $sql = "SELECT id, name, email, phone, license_no, location, role 
            FROM users WHERE id=$id LIMIT 1";
} else {
    $emailEsc = mysqli_real_escape_string($conn, $email);
    $sql = "SELECT id, name, email, phone, license_no, location, role 
            FROM users WHERE email='$emailEsc' LIMIT 1";
}

$res = mysqli_query($conn, $sql);

if ($row = mysqli_fetch_assoc($res)) {
    echo json_encode([
        "success" => true,
        "profile" => $row
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "User not found"
    ]);
}

mysqli_close($conn);
