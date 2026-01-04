let minutes = 15;
let seconds = 0;
let lotId = localStorage.getItem('slotNo'); // Retrieve the selected lot ID

let intervalId = setInterval(() => {
    seconds -= 1;
    if (seconds < 0) {
        minutes -= 1;
        seconds = 59;
    }
    document.getElementById('minutes').innerHTML = minutes.toString().padStart(2, '0');
    document.getElementById('seconds').innerHTML = seconds.toString().padStart(2, '0');
    
    let progress = (minutes * 60 + seconds) / 900;
    document.querySelector('.progress').style.strokeDashoffset = 282 - 282 * progress;

    if (minutes <= 0 && seconds <= 0) {
        clearInterval(intervalId);
        cancelBooking(); // Timer expired, cancel booking
    }
}, 1000);

function cancelBooking() {
    fetch('book_lot.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ lotId: lotId, action: 'release' })
    }).then(response => response.json())
      .then(result => {
          if (result.success) {
              window.location.href = 'lot.html'; // Redirect back to lot selection page
          } else {
              alert("Error releasing the lot. Please try again.");
          }
      });
}


function confirmBooking() {
    clearInterval(intervalId); // Stop the timer when booking is confirmed
    window.location.href = 'redt.php'; // Redirect to red ticket page
}
