<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include __DIR__ . "/config.php";

/**
 * Expecting FORM-DATA (Postman → Body → form-data)
 */

$rental_start_date = trim($_POST['rental_start_date'] ?? '');
$rental_end_date   = trim($_POST['rental_end_date'] ?? '');
$pickup_time       = trim($_POST['pickup_time'] ?? '');
$delivery_address  = trim($_POST['delivery_address'] ?? '');
$full_name         = trim($_POST['full_name'] ?? '');
$phone_number      = trim($_POST['phone_number'] ?? '');

// ✅ Validation
if (
    !$rental_start_date ||
    !$rental_end_date ||
    !$pickup_time ||
    !$delivery_address ||
    !$full_name ||
    !$phone_number
) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

// ✅ Insert booking
$stmt = $conn->prepare(
    "INSERT INTO equipment_bookings
    (rental_start_date, rental_end_date, pickup_time, delivery_address, full_name, phone_number)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssssss",
    $rental_start_date,
    $rental_end_date,
    $pickup_time,
    $delivery_address,
    $full_name,
    $phone_number
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Booking created successfully",
        "booking_id" => $stmt->insert_id
    ]);
} else {
    echo json_encode([
        "success" => false,
        "message" => "Failed to create booking"
    ]);
}

$stmt->close();
$conn->close();
