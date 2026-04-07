<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once 'config.php';
mysqli_set_charset($conn, 'utf8mb4');

// Read JSON body
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid JSON"]);
    exit;
}

$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if ($email === '' || $password === '') {
    echo json_encode(["success" => false, "message" => "Email and password required"]);
    exit;
}

// Prepared statement to fetch admin by email
$stmt = mysqli_prepare($conn, "SELECT id, name, email, password, role FROM admins WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result || mysqli_num_rows($result) === 0) {
    echo json_encode(["success" => false, "message" => "Invalid credentials"]);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    exit;
}

$admin = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// Temporary debug log (goes to PHP error log) — remove when issue is resolved
error_log("LOGIN DEBUG: email={$email}, id={$admin['id']}, stored_len=" . strlen($admin['password']) . ", stored_preview=" . substr($admin['password'], 0, 8));

// Authenticate: preferred: password_verify; fallback: migrate plaintext on success
$authenticated = false;
$stored = $admin['password'];

// If it looks like a bcrypt hash, prefer password_verify
if (preg_match('/^\$2[aby]\$/', $stored) && password_verify($password, $stored)) {
    $authenticated = true;
} else {
    // Compare plaintext (trim both to reduce whitespace mismatch) — for legacy accounts
    if ($password === $stored || trim($password) === trim($stored)) {
        // Migrate to a secure hash on first successful login
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        $uStmt = mysqli_prepare($conn, "UPDATE admins SET password = ? WHERE id = ? LIMIT 1");
        mysqli_stmt_bind_param($uStmt, "si", $newHash, $admin['id']);
        mysqli_stmt_execute($uStmt);
        mysqli_stmt_close($uStmt);
        $authenticated = true;
    } elseif (password_verify($password, $stored)) {
        // Accept other valid hashes
        $authenticated = true;
    }
}

if (!$authenticated) {
    echo json_encode(["success" => false, "message" => "Invalid credentials"]);
    mysqli_close($conn);
    exit;
}

// Success — return admin info (no password)
echo json_encode([
    "success" => true,
    "message" => "Login successful",
    "admin" => [
        "id" => (int)$admin['id'],
        "name" => $admin['name'],
        "email" => $admin['email'],
        "role" => $admin['role']
    ]
]);

mysqli_close($conn);