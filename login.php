<?php
header("Content-Type: application/json");
require_once "config.php";

// Read FORM-DATA
$emailOrPhone = trim($_POST['emailOrPhone'] ?? '');
$password     = trim($_POST['password'] ?? '');

// Validation
if ($emailOrPhone === '' || $password === '') {
    echo json_encode([
        "success" => false,
        "message" => "Please enter email/phone and password"
    ]);
    exit;
}

// Fetch user by email OR phone
$stmt = $conn->prepare(
    "SELECT email, full_name, password
     FROM users
     WHERE email = ? OR phone = ?"
);
$stmt->bind_param("ss", $emailOrPhone, $emailOrPhone);
$stmt->execute();
$result = $stmt->get_result();

if ($user = $result->fetch_assoc()) {

    // Verify password (VERY IMPORTANT)
    if (password_verify($password, $user['password'])) {
        echo json_encode([
            "success"  => true,
            "message"  => "Login successful",
            "email"    => $user['email'],
            "fullName" => $user['full_name']
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Invalid email/phone or password"
        ]);
    }

} else {
    echo json_encode([
        "success" => false,
        "message" => "Invalid email/phone or password"
    ]);
}
