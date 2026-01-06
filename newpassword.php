<?php
header("Content-Type: application/json");

// Use shared config
include __DIR__ . "/config.php";

// Create PDO-style interface using mysqli from config
$pdo = new PDO(
    "mysql:host=localhost;dbname=agrirent;charset=utf8",
    "root",
    "",
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

// ---------- READ JSON ----------
$data = json_decode(file_get_contents("php://input"), true);

$email = trim($data["email"] ?? "");
$newPassword = $data["new_password"] ?? "";
$retypePassword = $data["retype_password"] ?? "";

// ---------- VALIDATION ----------
if (!$email || !$newPassword || !$retypePassword) {
    http_response_code(400);
    echo json_encode(["error" => "All fields are required"]);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid email"]);
    exit;
}

if ($newPassword !== $retypePassword) {
    http_response_code(400);
    echo json_encode(["error" => "Passwords do not match"]);
    exit;
}

if (strlen($newPassword) < 6) {
    http_response_code(400);
    echo json_encode(["error" => "Password must be at least 6 characters"]);
    exit;
}

// ---------- CHECK USER ----------
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->rowCount() === 0) {
    http_response_code(404);
    echo json_encode(["error" => "User not found"]);
    exit;
}

// ---------- UPDATE PASSWORD ----------
$hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);

$stmt = $pdo->prepare(
    "UPDATE users SET password = ? WHERE email = ?"
);
$stmt->execute([$hashedPassword, $email]);

// ---------- RESPONSE ----------
echo json_encode([
    "success" => true,
    "message" => "Password updated successfully"
]);
