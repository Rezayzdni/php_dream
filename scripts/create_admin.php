<?php
// Usage (from project root):
// php scripts/create_admin.php admin_username "AdminPassword123" admin@example.com 09121234567 admin

if (php_sapi_name() !== 'cli') {
    echo "This script must be run from the command line.\n";
    exit(1);
}

if ($argc < 3) {
    echo "Usage: php scripts/create_admin.php <username> <password> [email] [phone] [role]\n";
    exit(1);
}

$username = $argv[1];
$password = $argv[2];
$email = $argv[3] ?? 'admin@example.com';
$phone = $argv[4] ?? '';
$role = $argv[5] ?? 'admin';

require_once __DIR__ . '/../connection.php';

// basic sanitization
$username = trim($username);
$email = trim($email);
$phone = trim($phone);
$role = trim($role);

// Check existing
$sql_check = "SELECT id FROM users WHERE username = ? LIMIT 1";
$stmt = mysqli_prepare($conn, $sql_check);
if (!$stmt) {
    echo "Prepare failed: " . mysqli_error($conn) . "\n";
    exit(1);
}
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    echo "A user with username '$username' already exists.\n";
    mysqli_stmt_close($stmt);
    exit(1);
}
mysqli_stmt_close($stmt);

// Hash password
$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert user (use prepared statement)
$profile = 'uploads/card1.png';
$sql = "INSERT INTO users (username, email, phoneNumber, password, profile_url, reg_date, role) VALUES (?, ?, ?, ?, ?, NOW(), ?)";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    echo "Prepare failed: " . mysqli_error($conn) . "\n";
    exit(1);
}
mysqli_stmt_bind_param($stmt, 'ssssss', $username, $email, $phone, $hash, $profile, $role);
$ok = mysqli_stmt_execute($stmt);
if ($ok) {
    echo "Admin user '$username' created successfully.\n";
} else {
    echo "Insert failed: " . mysqli_stmt_error($stmt) . "\n";
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
