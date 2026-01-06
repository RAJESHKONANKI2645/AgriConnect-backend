<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include __DIR__ . "/config.php";

// Read POST data
$start_date = $_POST['start_date'] ?? '';
$end_date   = $_POST['end_date'] ?? '';
$pickup_time = $_POST['pickup_time'] ?? '';
$address    = $_POST['address'] ?? '';
$full_name  = $_POST['full_name'] ?? '';
$phone      = $_POST['phone'] ?? '';
$daily_price = $_POST['daily_price'] ?? 2200;
$rental_days = $_POST['rental_days'] ?? 1;
$total_amount = $_POST['total_amount'] ?? 0;

// Validation
if (
    empty($start_date) ||
    empty($end_date) ||
    empty($pickup_time) ||
    empty($address) ||
    empty($full_name) ||
    empty($phone)
) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

// Insert booking
$stmt = $conn->prepare("
    INSERT INTO mahindra_bookings
    (rental_start_date, rental_end_date, pickup_time, delivery_address,
     full_name, phone, daily_price, rental_days, total_amount)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "ssssssiii",
    $start_date,
    $end_date,
    $pickup_time,
    $address,
    $full_name,
    $phone,
    $daily_price,
    $rental_days,
    $total_amount
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Mahindra booking saved successfully",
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
