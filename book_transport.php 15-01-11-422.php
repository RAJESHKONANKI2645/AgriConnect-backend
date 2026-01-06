<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include __DIR__ . "/config.php";

// Read POST data
$vehicle_type      = trim($_POST['vehicle_type'] ?? '');
$vehicle_capacity  = trim($_POST['vehicle_capacity'] ?? '');
$base_price        = trim($_POST['base_price'] ?? '');

$pickup_address    = trim($_POST['pickup_address'] ?? '');
$drop_address      = trim($_POST['drop_address'] ?? '');

$transport_date    = trim($_POST['transport_date'] ?? '');
$transport_time    = trim($_POST['transport_time'] ?? '');

$cargo_type        = trim($_POST['cargo_type'] ?? '');
$estimated_weight  = trim($_POST['estimated_weight'] ?? '');

$service_fee       = trim($_POST['service_fee'] ?? '');
$total_price       = trim($_POST['total_price'] ?? '');

// Validation
if (
    !$vehicle_type ||
    !$vehicle_capacity ||
    !$base_price ||
    !$pickup_address ||
    !$drop_address ||
    !$transport_date ||
    !$transport_time ||
    !$cargo_type ||
    !$estimated_weight ||
    !$service_fee ||
    !$total_price
) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required",
        "received" => $_POST
    ]);
    exit;
}

// Insert booking
$stmt = $conn->prepare(
    "INSERT INTO transport_bookings
    (vehicle_type, vehicle_capacity, base_price,
     pickup_address, drop_address,
     transport_date, transport_time,
     cargo_type, estimated_weight,
     service_fee, total_price)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssissssssii",
    $vehicle_type,
    $vehicle_capacity,
    $base_price,
    $pickup_address,
    $drop_address,
    $transport_date,
    $transport_time,
    $cargo_type,
    $estimated_weight,
    $service_fee,
    $total_price
);

$stmt->execute();

echo json_encode([
    "success" => true,
    "message" => "Transport booking successful",
    "booking_id" => $stmt->insert_id
]);

$stmt->close();
$conn->close();
