<?php
header("Content-Type: application/json");
include __DIR__ . "/config.php";

// Check if email exists (GET request from iOS app)
$email = trim($_GET['email'] ?? '');

if (empty($email)) {
    echo json_encode([
        "success" => false,
        "exists" => false,
        "message" => "Email is required"
    ]);
    exit;
}

// Check if user exists
$stmt = $conn->prepare("SELECT email FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "success" => true,
        "exists" => true,
        "message" => "Email found"
    ]);
} else {
    echo json_encode([
        "success" => false,
        "exists" => false,
        "message" => "Email not registered"
    ]);
}

$stmt->close();
$conn->close();
