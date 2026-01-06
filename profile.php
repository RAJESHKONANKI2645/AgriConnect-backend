<?php
header("Content-Type: application/json");
require_once "config.php";

$method = $_SERVER['REQUEST_METHOD'];

/*
|--------------------------------------------------------------------------
| GET → Fetch profile data
| URL: profile.php?email=user@email.com
|--------------------------------------------------------------------------
*/
if ($method === 'GET') {

    $email = trim($_GET['email'] ?? '');

    if (!$email) {
        echo json_encode([
            "success" => false,
            "message" => "Email is required"
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "SELECT full_name, email, phone, location, address
         FROM users
         WHERE email = ?"
    );
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            "success" => true,
            "data" => $row
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "User not found"
        ]);
    }

    exit;
}

/*
|--------------------------------------------------------------------------
| POST → Update profile data
| Body: JSON
|--------------------------------------------------------------------------
*/
if ($method === 'POST') {

    $data = json_decode(file_get_contents("php://input"), true);

    $email    = trim($data['email'] ?? '');
    $fullName = trim($data['fullName'] ?? '');
    $phone    = trim($data['phone'] ?? '');
    $location = trim($data['location'] ?? '');
    $address  = trim($data['address'] ?? '');

    if (!$email || !$fullName || !$phone) {
        echo json_encode([
            "success" => false,
            "message" => "Missing required fields"
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "UPDATE users
         SET full_name = ?, phone = ?, location = ?, address = ?
         WHERE email = ?"
    );

    $stmt->bind_param(
        "sssss",
        $fullName,
        $phone,
        $location,
        $address,
        $email
    );

    if ($stmt->execute()) {
        echo json_encode([
            "success" => true,
            "message" => "Profile updated successfully"
        ]);
    } else {
        echo json_encode([
            "success" => false,
            "message" => "Failed to update profile"
        ]);
    }

    exit;
}

/*
|--------------------------------------------------------------------------
| Unsupported method
|--------------------------------------------------------------------------
*/
echo json_encode([
    "success" => false,
    "message" => "Invalid request method"
]);
