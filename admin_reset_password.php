<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

$email = trim($data['email'] ?? '');
$newPassword = $data['new_password'] ?? '';

if (empty($email) || empty($newPassword)) {
    echo json_encode(["success" => false, "message" => "Email and new password required"]);
    exit;
}

if (strlen($newPassword) < 6) {
    echo json_encode(["success" => false, "message" => "Password must be at least 6 characters"]);
    exit;
}

// Check if admin exists
$stmt = mysqli_prepare($conn, "SELECT id FROM admins WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) === 0) {
    mysqli_stmt_close($stmt);
    echo json_encode(["success" => false, "message" => "Email not found"]);
    exit;
}
mysqli_stmt_close($stmt);

// Update password
$hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
$updateStmt = mysqli_prepare($conn, "UPDATE admins SET password = ? WHERE email = ?");
mysqli_stmt_bind_param($updateStmt, "ss", $hashedPassword, $email);

if (mysqli_stmt_execute($updateStmt)) {
    echo json_encode(["success" => true, "message" => "Password reset successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Failed to reset password"]);
}

mysqli_stmt_close($updateStmt);
mysqli_close($conn);
