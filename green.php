<?php
// Start the session to access session variables

session_start();

// Check if the user is logged in and fetch vehicle_id
//$vehicle_id = 'Not provided';
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true)  {
    if (isset($_SESSION['vehicle_id'])) 
    {
        $vehicle_id = $_SESSION['vehicle_id'];
    }
} else {
    // Redirect to login page if not logged in
    header("Location: login_register.php");
    exit();
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Green Ticket</title>
    <link rel="stylesheet" href="green.css">
    <!-- Add Font Awesome CDN link in your HTML <head> if not included -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<!-- Logout button with icon -->
<button class="Lot-btn logout" onclick="window.location.href='logout.php';">
    <i class="fas fa-sign-out-alt"></i> Logout
</button>

</head>
<body>
            
        <div class="green-ticket">
        <div class="ticket">
            
            <div class="ticket-header">
           
             <h2>Parking Ticket</h2>
               
            </div>
           
            <div class="ticket-body">
                <h4>
                <p>Ticket ID: <span id="ticketId"></span></p>
                <!-- <p>Vehicle ID: <span id="vehicle-id"></span></p> -->
                <p>Vehicle ID: <span id="vehicle_id"><?php echo $vehicle_id; ?></span></p> <!-- Vehicle ID populated with PHP -->
                <p>Slot No: <span id="slot-no"></span></p>
                <p>Total Time: <span id="total-time"></span></p>
                <p>Total Cost: <span id="total-cost"></span></p>
            </h4>
            </div>
            <div class="ticket-footer">
            <!-- <button class="Lot-btn">Go to Parking Lot</button> -->
            <button class="Lot-btn" onclick="window.location.href='lot.html';">Go to Parking Lot</button>
            
            </div>
        </div>
    </div>
    <script src="green.js"></script>
    
</body>
</html>
