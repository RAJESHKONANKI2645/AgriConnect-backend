<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include __DIR__ . "/config.php";

/* ===============================
   READ FORM DATA
================================ */
$equipment_id     = $_POST['equipment_id'] ?? '';
$user_email       = $_POST['user_email'] ?? '';
$start_date       = $_POST['start_date'] ?? '';
$end_date         = $_POST['end_date'] ?? '';
$pickup_time      = $_POST['pickup_time'] ?? '';
$delivery_address = $_POST['delivery_address'] ?? '';
$contact_name     = $_POST['contact_name'] ?? '';
$contact_phone    = $_POST['contact_phone'] ?? '';

/* ===============================
   VALIDATION
================================ */
if (
    empty($equipment_id) ||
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

/* ===============================
   FIXED HARVESTER VALUES
   (server-controlled, not UI)
================================ */
$equipment_type    = "Harvester";
$equipment_name    = "Combine Harvester CH450";
$daily_price       = 5500;
$delivery_fee      = 300;
$service_fee       = 200;
$security_deposit  = 5000;

/* ===============================
   CALCULATIONS
================================ */
$start = new DateTime($start_date);
$end   = new DateTime($end_date);
$rental_days = max($start->diff($end)->days, 1);

$rental_amount = $daily_price * $rental_days;
$total_amount  = $rental_amount + $delivery_fee + $service_fee;

/* ===============================
   INSERT BOOKING
================================ */
$stmt = $conn->prepare("
    INSERT INTO harvester_booking (
        equipment_id,
        equipment_type,
        equipment_name,
        user_email,
        start_date,
        end_date,
        pickup_time,
        delivery_address,
        contact_name,
        contact_phone,
        rental_days,
        daily_price,
        rental_amount,
        delivery_fee,
        service_fee,
        security_deposit,
        total_amount
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param(
    "isssssssssiiiiiii",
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
        "message" => "Database error",
        "error" => $stmt->error
    ]);
}

$stmt->close();
$conn->close();
