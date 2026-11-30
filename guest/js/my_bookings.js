document.getElementById("my_bookingsForm").addEventListener("submit", function(event) {
    let isValid = true;

    
    document.getElementById("my_bookings_bookingidError").textContent = "";

   
    let bookingId = document.getElementById("booking_id").value.trim();
    let status = document.getElementById("booking_status").value;
    let checkInDate = document.getElementById("check_in_date").value;

    
    if (bookingId === "" && status === "" && checkInDate === "") {
        document.getElementById("my_bookings_bookingidError").textContent = "Please enter a booking ID or select a search filter.";
        isValid = false;
    }

    
    if (!isValid) {
        event.preventDefault();
    }
});

document.getElementById("my_bookingsForm").addEventListener("reset", function() {
    setTimeout(function() {
        document.getElementById("my_bookings_bookingidError").textContent = "";
    }, 0);
});
