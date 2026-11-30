document.getElementById("receptionistForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("modify_booking_idError").textContent = "";
    document.getElementById("new_checkin_dateError").textContent = "";
    document.getElementById("new_checkout_dateError").textContent = "";

    let bookingId = document.getElementById("modify_booking_id").value.trim();
    let checkin = document.getElementById("new_checkin_date").value;
    let checkout = document.getElementById("new_checkout_date").value;

    if (bookingId === "") {
        document.getElementById("modify_booking_idError").textContent = "Booking ID is required.";
        isValid = false;
    }

    if (checkin === "") {
        document.getElementById("new_checkin_dateError").textContent = "Please select a check-in date.";
        isValid = false;
    }

    if (checkout === "") {
        document.getElementById("new_checkout_dateError").textContent = "Please select a check-out date.";
        isValid = false;
    }

    if (checkin !== "" && checkout !== "" && checkout <= checkin) {
        document.getElementById("new_checkout_dateError").textContent = "Check-out date must be after check-in date.";
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }
});

document.getElementById("receptionistForm").addEventListener("reset", function() {
    document.querySelectorAll(".validation-error").forEach(function(error) {
        error.textContent = "";
    });
});
