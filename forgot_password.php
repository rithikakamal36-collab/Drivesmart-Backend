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

// Expecting keys: "email" and "new_password"
$email = trim($data['email'] ?? '');
$newPassword = $data['new_password'] ?? '';

// Basic validation
if ($email === '' || $newPassword === '') {
    echo json_encode(["success" => false, "message" => "Email and new password required"]);
    exit;
}
if (strlen($newPassword) < 6) {
    echo json_encode(["success" => false, "message" => "Password must be at least 6 characters"]);
    exit;
}

// Check user exists
$checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
if (!$checkStmt) {
    echo json_encode(["success" => false, "message" => "Server error"]);
    exit;
}
mysqli_stmt_bind_param($checkStmt, "s", $email);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_store_result($checkStmt);
if (mysqli_stmt_num_rows($checkStmt) === 0) {
    mysqli_stmt_close($checkStmt);
    echo json_encode(["success" => false, "message" => "Email not found"]);
    exit;
}
mysqli_stmt_close($checkStmt);

// Hash and update
$hashed = password_hash($newPassword, PASSWORD_DEFAULT);
$updateStmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = ?");
if (!$updateStmt) {
    echo json_encode(["success" => false, "message" => "Server error"]);
    exit;
}
mysqli_stmt_bind_param($updateStmt, "ss", $hashed, $email);
$ok = mysqli_stmt_execute($updateStmt);
mysqli_stmt_close($updateStmt);
mysqli_close($conn);

if ($ok) {
    echo json_encode(["success" => true, "message" => "Password reset successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to reset password"]);
}
