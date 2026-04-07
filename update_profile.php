<?php
header("Content-Type: application/json");
require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true) ?? [];
// Accept JSON, form-encoded POST, or query params (for convenience)
$data = array_merge($data, $_POST ?? [], $_GET ?? []);

$email = trim($data['email'] ?? '');
$user_id = isset($data['user_id']) ? intval($data['user_id']) : 0;
$name = trim($data['name'] ?? '');
$phone = trim($data['phone'] ?? '');
$license = trim($data['license_no'] ?? $data['license_id'] ?? '');
$location = trim($data['location'] ?? $data['state'] ?? '');

if ($email === '' && $user_id === 0) {
    echo json_encode(["success" => false, "message" => "Email or user_id required"]);
    exit;
}

if ($name === '') {
    echo json_encode(["success" => false, "message" => "Name required"]);
    exit;
}

$fields = [];
$params = [];
$types = '';

if ($name !== '') { $fields[] = 'name=?'; $params[] = $name; $types .= 's'; }
if ($phone !== '') { $fields[] = 'phone=?'; $params[] = $phone; $types .= 's'; }
if ($license !== '') { $fields[] = 'license_no=?'; $params[] = $license; $types .= 's'; }
if ($location !== '') { $fields[] = 'location=?'; $params[] = $location; $types .= 's'; }

if (count($fields) === 0) {
    echo json_encode(["success" => false, "message" => "No fields to update"]);
    exit;
}

if ($user_id > 0) {
    $where = "id=?";
    $types .= 'i';
    $params[] = $user_id;
} else {
    $where = "email=?";
    $types .= 's';
    $params[] = $email;
}

$sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE $where LIMIT 1";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    echo json_encode(["success" => false, "message" => "Prepare failed"]);
    exit;
}

// Bind params dynamically (mysqli requires references)
$bind_names = [];
$bind_names[] = $types;
for ($i = 0; $i < count($params); $i++) {
    $bind_name = 'bind' . $i;
    $$bind_name = $params[$i];
    $bind_names[] = &$$bind_name;
}
call_user_func_array([$stmt, 'bind_param'], $bind_names);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo json_encode(["success" => true, "message" => "Profile updated"]);
    } else {
        echo json_encode(["success" => false, "message" => "No changes made"]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Update failed"]);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
