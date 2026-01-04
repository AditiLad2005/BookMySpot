<?php
session_start();
$vehicle_id = $_SESSION['vehicle_id'];
$data = json_decode(file_get_contents("php://input"));
$lotId = (int) str_replace('lot', '', $data->lotId);

$conn = new mysqli('localhost', 'root', '', 'bookmyspot');

// Check if the action is to release or book
if (isset($data->action) && $data->action == "release") {
    // Release the lot if action is "release"
    $stmt = $conn->prepare("UPDATE lots SET status = 'available', booked_by = NULL, booking_start = NULL WHERE lot_id = ?");
    $stmt->bind_param("i", $lotId);
    
} else {
    // Book the lot if action is "book"
    $stmt = $conn->prepare("UPDATE lots SET status = 'booked', booked_by = ?, booking_start = NOW() WHERE lot_id = ? AND status = 'available'");
    $stmt->bind_param("si", $vehicle_id, $lotId);
}

$stmt->execute();

// Check if the update was successful
echo json_encode(["success" => $stmt->affected_rows > 0]);

$stmt->close();
$conn->close();
?>
