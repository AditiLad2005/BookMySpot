// Generate a random ticket ID
const ticketId = Math.floor(Math.random() * 1000000);
document.getElementById('ticket-id').innerHTML = ticketId;

// Store the ticket ID in localStorage so that it can be retrieved on redt.php
localStorage.setItem('ticketId', ticketId);

// Retrieve the slot number from localStorage (if already set somewhere earlier)
const slotNo = localStorage.getItem('slotNo');
document.getElementById('slot-no').innerHTML = slotNo;








