<?php
header("Content-Type: application/json");
include __DIR__ . "/config.php";

/* =========================
   READ FORM-DATA (Postman)
========================= */
$equipment_id      = $_POST["equipment_id"] ?? "";
$user_email        = $_POST["user_name"] ?? "";   // using your Postman key
$start_date        = $_POST["start_date"] ?? "";
$end_date          = $_POST["end_date"] ?? "";
$pickup_time       = $_POST["pickup_time"] ?? "";
$delivery_address  = $_POST["delivery_address"] ?? "";
$contact_name      = $_POST["contact_name"] ?? "";
$contact_phone     = $_POST["contact_phone"] ?? "";

/* =========================
   VALIDATION
========================= */
if (
    empty($equipment_id) || empty($user_email) ||
    empty($start_date) || empty($end_date) ||
    empty($pickup_time) || empty($delivery_address) ||
    empty($contact_name) || empty($contact_phone)
) {
    echo json_encode([
        "success" => false,
        "message" => "Missing required fields"
    ]);
    exit;
}

/* =========================
   FETCH EQUIPMENT PRICING
========================= */
$stmt = $conn->prepare("
    SELECT price_per_day, delivery_fee, service_fee, security_deposit
    FROM equipment
    WHERE equipment_id = ?
");
$stmt->bind_param("i", $equipment_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode([
        "success" => false,
        "message" => "Invalid equipment ID"
    ]);
    exit;
}

$equipment = $result->fetch_assoc();

/* =========================
   CALCULATIONS
========================= */
$start = new DateTime($start_date);
$end   = new DateTime($end_date);
$rental_days = max($start->diff($end)->days, 1);

$daily_price     = $equipment["price_per_day"];
$delivery_fee    = $equipment["delivery_fee"];
$service_fee     = $equipment["service_fee"];
$security_deposit= $equipment["security_deposit"];

$rental_amount = $daily_price * $rental_days;
$total_amount  = $rental_amount + $delivery_fee + $service_fee;

/* =========================
   INSERT BOOKING
========================= */
$stmt = $conn->prepare("
    INSERT INTO rotavator_booking (
        equipment_id, user_email,
        start_date, end_date, pickup_time,
        delivery_address, contact_name, contact_phone,
        rental_days, daily_price, rental_amount,
        delivery_fee, service_fee, security_deposit,
        total_amount
    ) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
");

$stmt->bind_param(
    "isssssssidiiiii",
    $equipment_id,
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

$stmt->execute();

echo json_encode([
    "success" => true,
    "message" => "Rotavator booking created successfully",
    "booking_id" => $stmt->insert_id,
    "total_amount" => $total_amount
]);

$stmt->close();
$conn->close();
