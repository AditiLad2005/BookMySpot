// Retrieve the total time and total cost from localStorage
const totalTime = localStorage.getItem('totalTime');
const totalCost = localStorage.getItem('totalCost');

// Display total time and total cost in the green ticket
document.getElementById('total-time').innerHTML = totalTime;
document.getElementById('total-cost').innerHTML = totalCost;



// Retrieve the slot number from localStorage
const ticketId = localStorage.getItem('ticketId');
document.getElementById('ticketId').innerHTML = ticketId;


// Retrieve the slot number from localStorage
const slotNo = localStorage.getItem('slotNo');
document.getElementById('slot-no').innerHTML = slotNo;



