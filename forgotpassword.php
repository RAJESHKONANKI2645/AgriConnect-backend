<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");

// ✅ Correct include path
include __DIR__ . "/config.php";   // make sure this file exists

// Read form-data
$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

// Validate input
if (empty($email) || empty($password)) {
    echo json_encode([
        "success" => false,
        "message" => "Email and password required"
    ]);
    exit;
}

// 1️⃣ Verify email exists (NO id column)
$stmt = $conn->prepare(
    "SELECT email FROM users WHERE email = ? LIMIT 1"
);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Email not registered"
    ]);
    exit;
}

// 2️⃣ Hash and update password (SECURE)
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $conn->prepare(
    "UPDATE users SET password = ? WHERE email = ?"
);
$stmt->bind_param("ss", $hashedPassword, $email);
$stmt->execute();

echo json_encode([
    "success" => true,
    "message" => "Password changed successfully"
]);

$stmt->close();
$conn->close();
