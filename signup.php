<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config.php";

// Get raw JSON data from Android app
$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

$name = mysqli_real_escape_string($conn, $data["name"]);
$email = mysqli_real_escape_string($conn, $data["email"]);
$password = $data["password"];

// Validate
if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "All fields required"]);
    exit;
}

// Check if email already exists
$query = "SELECT id FROM users WHERE email = '$email' LIMIT 1";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo json_encode(["success" => false, "message" => "Email already registered"]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert new user
$insertQuery = "INSERT INTO users (name, email, password) 
                VALUES ('$name', '$email', '$hashedPassword')";

if (mysqli_query($conn, $insertQuery)) {
    echo json_encode([
        "success" => true,
        "message" => "User registered successfully"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to register user"
    ]);
}

mysqli_close($conn);
