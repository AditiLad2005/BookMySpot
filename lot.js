const lots = document.querySelectorAll('.lot');


// Simulate lot availability (replace with actual data from backend)
const lotStatus = {
    lot1: 'available',
    lot2: 'available',
    lot3: 'available',
    lot4: 'available',
    lot5: 'available',
    lot6: 'available',
    lot7: 'available',
    lot8: 'available',
};


// Apply status to each lot
lots.forEach((lot) => {
    const lotId = lot.id;
   
    if (lotStatus[lotId] === 'booked') {
        lot.classList.add('booked');
        lot.style.pointerEvents = 'none'; // Prevent interaction
    } else {
        lot.classList.add('available');
    }


    lot.addEventListener('click', () => {
        if (lotStatus[lotId] === 'available') {
            // Store the selected slot number in localStorage
            localStorage.setItem('slotNo', lotId);


            // Redirect to the ticket page
            window.location.href = 'greyt.php';
        }
    });
});


let lotMinutes = 60;
let lotSeconds = 0;
let lotIntervalId = setInterval(() => {
    
    document.getElementById('lot-minutes').innerHTML = lotMinutes.toString().padStart(2, '0');
    document.getElementById('lot-seconds').innerHTML = lotSeconds.toString().padStart(2, '0');


    // When the 1-hour timer hits 0, start the count-up and show on the red ticket
    if (lotMinutes <= 0 && lotSeconds <= 0) {
        clearInterval(lotIntervalId);
        startCountUp();  // Start counting up and calculating extra charges
    }
}, 1000);


function startCountUp() {
    let extraMinutes = 0;
    let extraSeconds = 0;
    let totalCharge = 0;


    let countUpIntervalId = setInterval(() => {
        extraSeconds += 1;
        if (extraSeconds >= 60) {
            extraMinutes += 1;
            extraSeconds = 0;
        }


        // Every 30 minutes, increase the charge
        if (extraMinutes > 0 && extraMinutes % 30 === 0) {
            if (extraMinutes <= 30) {
                totalCharge += 50;
            } else {
                totalCharge += 100;
            }
            updateRedTicket(extraMinutes, totalCharge);
        }


        // Update UI for count-up timer (optional, if needed to display)
    }, 1000);
}


// Update the red ticket with extra time and charge
function updateRedTicket(extraMinutes, totalCharge) {
    // Logic to update the red ticket page (e.g., redt.html) with the charge and extra time
    document.getElementById('total-charge').innerHTML = "Total Charge: ₹" + totalCharge;
    document.getElementById('extra-time').innerHTML = "Extra Time: " + extraMinutes + " mins";
}













async function fetchLotStatus() {
    const response = await fetch('fetch_lots.php');
    const lotStatus = await response.json();
    const lots = document.querySelectorAll('.lot');

    lots.forEach(lot => {
        const lotId = lot.id;
        if (lotStatus[lotId] === 'booked') {
            lot.classList.add('booked');
            lot.style.pointerEvents = 'none'; // Block interaction
        } else {
            lot.classList.add('available');
            lot.style.pointerEvents = 'auto'; // Allow interaction
        }
    });
}

fetchLotStatus(); // Initial fetch
setInterval(fetchLotStatus, 5000); // Fetch status every 5 seconds

lots.forEach((lot) => {
    lot.addEventListener('click', async () => {
        const lotId = lot.id;
        const response = await fetch('book_lot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ lotId, action: 'book' })
        });
        const result = await response.json();

        if (result.success) {
            localStorage.setItem('slotNo', lotId); // Store slot number
            window.location.href = 'greyt.php';
        } else {
            alert("Sorry, this lot has been booked by someone else.");
            fetchLotStatus(); // Refresh the lot status
        }
    });
});


