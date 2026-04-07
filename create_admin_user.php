<?php
// create_admin_user.php
// This script creates the admin@drivesmart.com user securely.

require_once 'config.php';

$email = 'admin@drivesmart.com';
$password = '123456'; // Default password requested
$name = 'System Admin';

// Check if user exists
$stmt = mysqli_prepare($conn, "SELECT id FROM admins WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);

if (mysqli_stmt_num_rows($stmt) > 0) {
    echo "User $email already exists.\n";
    // Optional: Update password
    mysqli_stmt_close($stmt);
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $upd = mysqli_prepare($conn, "UPDATE admins SET password = ? WHERE email = ?");
    mysqli_stmt_bind_param($upd, "ss", $hash, $email);
    if (mysqli_stmt_execute($upd)) {
        echo "Password for $email updated to '$password'.\n";
    } else {
        echo "Failed to update password.\n";
    }
    mysqli_stmt_close($upd);
} else {
    mysqli_stmt_close($stmt);
    // Create new user
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = mysqli_prepare($conn, "INSERT INTO admins (name, email, password, role) VALUES (?, ?, ?, 'Admin')");
    mysqli_stmt_bind_param($ins, "sss", $name, $email, $hash);
    if (mysqli_stmt_execute($ins)) {
        echo "Successfully created admin user: $email with password: $password\n";
    } else {
        echo "Failed to create user: " . mysqli_error($conn) . "\n";
    }
    mysqli_stmt_close($ins);
}

mysqli_close($conn);
