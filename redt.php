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
    <title>Red Ticket</title>
    <link rel="stylesheet" href="redt.css">
</head>
<body>
    <div class="timer">
        <p id="buffer-timer-message">Time left to park your car</p>
        <h1><span id="minutes">15</span>:<span id="seconds">00</span></h1>
        <p id="buffer-timer-message">Hurry up!</p>
    </div>
   
    <div class="ticket-container">
        <div class="ticket-box">
            <div class="ticket-header">
                <h2>Parking Ticket</h2>
            </div>
            <h4>
            
                <!-- <p>Ticket ID: <span id="ticketId"></span></p>  -->
                <p>Ticket ID: <span id="ticketId"></span></p>   
                
                <!-- <p id="vehicle-id">Vehicle ID: <span id="vehicle-id-value"></span></p> -->
                <p>Vehicle ID: <span id="vehicle_id"><?php echo $vehicle_id; ?></span></p> <!-- Vehicle ID populated with PHP -->
                <p>Slot No: <span id="slot-no"></span></p>
                

                <!-- <p id="slot-no">Slot No: <span id="slot-no-value"></span></p> -->
                <p id="time-left">Time Left: <span id="time-left-value">1:00:00</span></p>
                <p id="count-up-timer">Extra Time: <span id="count-up-timer-value">00:00:00</span></p>
                <table>
                    <tr>
                        <th>Cost</th>
                        <th>Time</th>
                    </tr>
                    <tr>
                        <td>₹100</td>
                        <td>1 hour</td>
                    </tr>
                    <tr>
                        <td>Total Time:</td>
                        <td id="total-time-value">1 hour</td>
                    </tr>
                    <tr>
                        <td>Total Cost:</td>
                        <td id="total-cost-value">₹100</td>
                    </tr>
                </table>
            </h4>
            <div class="ticket-footer">
                <div class="pay-now-container">
                    <!-- <button id="pay-now-btn">Pay Now</button> -->
                    <button id = "pay-now-btn" class="pay-now-btn" onclick="window.location.href='green.php';">Pay Now</button>
                    

                </div>
            </div>
        </div>
    </div>


    <script src="redt.js"></script>
    <!-- <a href="green.html"></a> -->
</body>
</html>

















