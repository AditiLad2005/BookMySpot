<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'bookmyspot');

$result = $conn->query("SELECT lot_id, status FROM lots");
$lotStatus = [];

while ($row = $result->fetch_assoc()) {
    $lotStatus['lot' . $row['lot_id']] = $row['status'];
}

echo json_encode($lotStatus);
?>
