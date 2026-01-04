// Retrieve the ticket ID from localStorage and display it
const ticketId = localStorage.getItem('ticketId');
document.getElementById('ticketId').innerHTML = ticketId;

// Retrieve the slot number from localStorage (if set earlier)
const slotNo = localStorage.getItem('slotNo');
document.getElementById('slot-no').innerHTML = slotNo;






// Start the 15-minute countdown timer (buffer time)
let bufferTimer = 15 * 60;  // 15 minutes in seconds
let bufferIntervalId = setInterval(() => {
    bufferTimer -= 1;
    let minutes = Math.floor(bufferTimer / 60);
    let seconds = bufferTimer % 60;
    document.getElementById('minutes').innerHTML = minutes.toString().padStart(2, '0');
    document.getElementById('seconds').innerHTML = seconds.toString().padStart(2, '0');


    if (bufferTimer <= 0) {
        clearInterval(bufferIntervalId);
        startTicketTimer();  // Start the 1-hour parking timer after 15 minutes
    }
}, 1000);


// Start the 1-hour parking timer
function startTicketTimer() {
    let ticketTimer = 60 * 60; // 1 hour in seconds
    let ticketIntervalId = setInterval(() => {
        ticketTimer -= 1;
        let hours = Math.floor(ticketTimer / 3600);
        let minutes = Math.floor((ticketTimer % 3600) / 60);
        let seconds = ticketTimer % 60;
        document.getElementById('time-left-value').innerHTML = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;


        if (ticketTimer <= 0) {
            clearInterval(ticketIntervalId);
            startCountUpTimer();  // After 1 hour, start the count-up timer
        }
    }, 1000);
}


// Start the count-up timer (for extra time charges after 1 hour)
function startCountUpTimer() {
    let countUpTimer = 0;
    let countUpIntervalId = setInterval(() => {
        countUpTimer += 1;
        let hours = Math.floor(countUpTimer / 3600);
        let minutes = Math.floor((countUpTimer % 3600) / 60);
        let seconds = countUpTimer % 60;
        document.getElementById('count-up-timer-value').innerHTML = `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;


        // Update the total time and cost dynamically
        let totalCost = calculateTotalCost(countUpTimer);
        document.getElementById('total-cost-value').innerHTML = `₹${totalCost}`;
        document.getElementById('total-time-value').innerHTML = `1h + ${hours.toString().padStart(2, '0')}h ${minutes.toString().padStart(2, '0')}m ${seconds.toString().padStart(2, '0')}s`;
    }, 1000);
}


// Calculate the total cost based on extra time
function calculateTotalCost(countUpTimer) {
    let baseCost = 100; // Base cost for the first hour
    let extraTimeInMinutes = Math.floor(countUpTimer / 60);  // Convert count-up time to minutes
    let extraCost = Math.floor(extraTimeInMinutes / 30) * 50; // ₹50 per 30 minutes
    return baseCost + extraCost;
}


// Handle the "Pay Now" button click
document.getElementById('pay-now-btn').addEventListener('click', () => {
    let totalTime = document.getElementById('total-time-value').innerHTML;
    let totalCost = document.getElementById('total-cost-value').innerHTML;


    // Store total time and total cost in localStorage
    localStorage.setItem('totalTime', totalTime);
    localStorage.setItem('totalCost', totalCost);

    setTimeout(() => {
        window.location.href = 'green.php';  // Redirect to a payment confirmation page
    }, 10);
});


document.getElementById("pay-now-btn").addEventListener("click", async () => {
    const slotNo = localStorage.getItem('slotNo'); // Get the slot number

    // Send request to release the lot
    const response = await fetch('book_lot.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ lotId: slotNo, action: 'release' })
    });
    
    const result = await response.json();
    if (result.success) {
        window.location.href = 'green.php'; // Redirect only if release is successful
    } else {
        alert("Error releasing the lot. Please try again.");
    }
});