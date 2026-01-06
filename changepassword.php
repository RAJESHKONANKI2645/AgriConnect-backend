<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include __DIR__ . "/config.php";

// Read POST form-data
$email            = trim($_POST['email'] ?? '');
$current_password = trim($_POST['current_password'] ?? '');
$new_password     = trim($_POST['new_password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

// Validate input
if (
    empty($email) ||
    empty($current_password) ||
    empty($new_password) ||
    empty($confirm_password)
) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

// New password match check
if ($new_password !== $confirm_password) {
    echo json_encode([
        "success" => false,
        "message" => "New password and confirm password do not match"
    ]);
    exit;
}

// 1️⃣ Find user
$stmt = $conn->prepare(
    "SELECT password FROM users WHERE email = ? LIMIT 1"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "User not found"
    ]);
    exit;
}

$row = $result->fetch_assoc();

// 2️⃣ Check current password (PLAIN TEXT – as per your setup)
if ($row['password'] !== $current_password) {
    echo json_encode([
        "success" => false,
        "message" => "Current password is incorrect"
    ]);
    exit;
}

// 3️⃣ Update password
$update = $conn->prepare(
    "UPDATE users SET password = ? WHERE email = ?"
);
$update->bind_param("ss", $new_password, $email);
$update->execute();

echo json_encode([
    "success" => true,
    "message" => "Password changed successfully"
]);

$conn->close();
