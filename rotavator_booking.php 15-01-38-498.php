<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include __DIR__ . "/config.php"; // must define $conn

// Read form-data
$equipment_id      = $_POST['equipment_id'] ?? '';
$equipment_name    = $_POST['equipment_name'] ?? '';
$user_email        = $_POST['user_email'] ?? '';

$start_date        = $_POST['start_date'] ?? '';
$end_date          = $_POST['end_date'] ?? '';
$pickup_time       = $_POST['pickup_time'] ?? '';

$delivery_address  = $_POST['delivery_address'] ?? '';
$contact_name      = $_POST['contact_name'] ?? '';
$contact_phone     = $_POST['contact_phone'] ?? '';

// Validate required fields
if (
    empty($equipment_id) ||
    empty($equipment_name) ||
    empty($user_email) ||
    empty($start_date) ||
    empty($end_date) ||
    empty($pickup_time) ||
    empty($delivery_address) ||
    empty($contact_name) ||
    empty($contact_phone)
) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

// Insert booking
$stmt = $conn->prepare("
    INSERT INTO rotavator_booking (
        equipment_id,
        equipment_name,
        user_email,
        start_date,
        end_date,
        pickup_time,
        delivery_address,
        contact_name,
        contact_phone
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "issssssss",
    $equipment_id,
    $equipment_name,
    $user_email,
    $start_date,
    $end_date,
    $pickup_time,
    $delivery_address,
    $contact_name,
    $contact_phone
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Rotavator booking created successfully",
        "booking_id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Database error"
    ]);
}

$stmt->close();
$conn->close();
