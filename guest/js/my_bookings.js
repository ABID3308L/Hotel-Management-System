const myBookingsForm = document.getElementById("my_bookingsForm");

if (myBookingsForm) {
    myBookingsForm.addEventListener("submit", function(event) {
        const dateInput = document.getElementById("check_in_date");
        const errorMessage = document.getElementById("my_bookings_bookingidError");
        errorMessage.textContent = "";

        if (dateInput.value !== "" && Number.isNaN(Date.parse(dateInput.value))) {
            event.preventDefault();
            errorMessage.textContent = "Please enter a valid check-in date.";
        }
    });

    myBookingsForm.addEventListener("reset", function() {
        setTimeout(function() {
            window.location.href = "my_bookings.html";
        }, 0);
    });
}
