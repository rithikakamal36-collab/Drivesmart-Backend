<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) { echo json_encode(["success"=>false,"message"=>"Invalid JSON"]); exit; }

$email = trim($data['email'] ?? '');
$pwd   = $data['password'] ?? '';

if ($email === '' || $pwd === '') {
    echo json_encode(["success"=>false,"message"=>"Email and password required"]); exit;
}

$emailEsc = mysqli_real_escape_string($conn, $email);
$q = "SELECT id,name,password FROM users WHERE email='$emailEsc' LIMIT 1";
$r = mysqli_query($conn, $q);
if (!$r || mysqli_num_rows($r) === 0) {
    echo json_encode(["success"=>false,"message"=>"Invalid credentials"]); exit;
}

$row = mysqli_fetch_assoc($r);
if (password_verify($pwd, $row['password'])) {
    // return any user data you need
    echo json_encode(["success"=>true,"message"=>"Login successful","user"=>["id"=>$row['id'],"name"=>$row['name'],"email"=>$email]]);
} else {
    echo json_encode(["success"=>false,"message"=>"Invalid credentials"]);
}
mysqli_close($conn);
