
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
    <title>Grey Ticket</title>
    <link rel="stylesheet" href="greyt.css">
</head>
<body>

    <div class="grey-ticket">
        <div class="ticket">
            <div class="ticket-header">
                <h2>Parking Ticket</h2>
            </div>
            
            <div class="ticket-body">
                <p>Ticket ID: <span id="ticket-id"></span></p>
                <p>Vehicle ID: <span id="vehicle_id"><?php echo $vehicle_id; ?></span></p> <!-- Vehicle ID populated with PHP -->
                <p>Slot No: <span id="slot-no"></span></p>
                <p>Time: <strong>1 hour</strong></p>
                <p>Cost: <strong>₹100</strong></p>
            </div>
            <div class="ticket-footer">
            <button class="proceed-btn" onclick="window.location.href='confirmation.html';">Proceed</button>

                
            </div>
        </div>
    </div>
    <script src="greyt.js"></script>
    
</body>
</html>

 


