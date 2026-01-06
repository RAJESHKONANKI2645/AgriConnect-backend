<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Content-Type: application/json");
include __DIR__ . "/config.php";

// Read POST data
$current_location   = trim($_POST['current_location'] ?? '');
$destination        = trim($_POST['destination'] ?? '');
$contact_number     = trim($_POST['contact_number'] ?? '');
$emergency_details  = trim($_POST['emergency_details'] ?? '');

// Validation
if (
    !$current_location ||
    !$destination ||
    !$contact_number ||
    !$emergency_details
) {
    echo json_encode([
        "success" => false,
        "message" => "All fields are required",
        "received" => $_POST
    ]);
    exit;
}

// Insert request
$stmt = $conn->prepare(
    "INSERT INTO emergency_transport_requests
     (current_location, destination, contact_number, emergency_details)
     VALUES (?, ?, ?, ?)"
);

$stmt->bind_param(
    "ssss",
    $current_location,
    $destination,
    $contact_number,
    $emergency_details
);

$stmt->execute();

echo json_encode([
    "success" => true,
    "message" => "Emergency transport requested successfully",
    "request_id" => $stmt->insert_id,
    "expected_response_time" => "5–10 minutes"
]);

$stmt->close();
$conn->close();
