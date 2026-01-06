<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include __DIR__ . "/config.php"; // must define $conn

// READ FORM-DATA
$equipment_id      = $_POST['equipment_id'] ?? '';
$equipment_type    = $_POST['equipment_type'] ?? '';
$equipment_name    = $_POST['equipment_name'] ?? '';
$user_email        = $_POST['user_email'] ?? '';

$start_date        = $_POST['start_date'] ?? '';
$end_date          = $_POST['end_date'] ?? '';
$pickup_time       = $_POST['pickup_time'] ?? '';
$delivery_address  = $_POST['delivery_address'] ?? '';
$contact_name      = $_POST['contact_name'] ?? '';
$contact_phone     = $_POST['contact_phone'] ?? '';

$rental_days       = $_POST['rental_days'] ?? '';
$daily_price       = $_POST['daily_price'] ?? '';
$rental_amount     = $_POST['rental_amount'] ?? '';
$delivery_fee      = $_POST['delivery_fee'] ?? '';
$service_fee       = $_POST['service_fee'] ?? '';
$security_deposit  = $_POST['security_deposit'] ?? '';
$total_amount      = $_POST['total_amount'] ?? '';

// VALIDATION
if (
    empty($equipment_id) || empty($equipment_type) || empty($equipment_name) ||
    empty($user_email) ||
    empty($start_date) || empty($end_date) || empty($pickup_time) ||
    empty($delivery_address) || empty($contact_name) || empty($contact_phone) ||
    empty($rental_days) || empty($daily_price) || empty($rental_amount) ||
    empty($delivery_fee) || empty($service_fee) || empty($security_deposit) ||
    empty($total_amount)
) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

// INSERT BOOKING
$stmt = $conn->prepare("
    INSERT INTO harvester_booking (
        equipment_id, equipment_type, equipment_name, user_email,
        start_date, end_date, pickup_time,
        delivery_address, contact_name, contact_phone,
        rental_days, daily_price, rental_amount,
        delivery_fee, service_fee, security_deposit, total_amount
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isssssssssidiiiii",
    $equipment_id,
    $equipment_type,
    $equipment_name,
    $user_email,
    $start_date,
    $end_date,
    $pickup_time,
    $delivery_address,
    $contact_name,
    $contact_phone,
    $rental_days,
    $daily_price,
    $rental_amount,
    $delivery_fee,
    $service_fee,
    $security_deposit,
    $total_amount
);

if ($stmt->execute()) {
    echo json_encode([
        "success" => true,
        "message" => "Harvester booking created successfully",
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
