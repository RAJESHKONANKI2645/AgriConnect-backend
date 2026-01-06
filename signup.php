<?php
header("Content-Type: application/json");
require_once "config.php";

// Read POST data
$fullName = trim($_POST['fullName'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = trim($_POST['password'] ?? '');

// Validation
if ($fullName === '' || $email === '' || $phone === '' || strlen($password) < 6) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid input"
    ]);
    exit;
}

// Check if email exists
$check = $conn->prepare("SELECT id FROM users WHERE email = ?");
$check->bind_param("s", $email);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    echo json_encode([
        "success" => false,
        "message" => "Email already registered"
    ]);
    exit;
}

// Hash password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert user
$stmt = $conn->prepare(
    "INSERT INTO users (email, full_name, phone, password)
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("ssss", $email, $fullName, $phone, $hashedPassword);

// Execute ONCE
$success = $stmt->execute();

// Response
echo json_encode([
    "success" => $success,
    "message" => $success
        ? "Account created successfully"
        : "Registration failed"
]);
