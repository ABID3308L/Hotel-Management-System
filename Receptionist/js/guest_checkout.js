document.getElementById("receptionistForm").addEventListener("submit", function(event) {
    let isValid = true;

    
    document.getElementById("checkout_booking_idError").textContent = "";
    document.getElementById("checkout_room_numberError").textContent = "";
    document.getElementById("keys_returnedError").textContent = "";
    document.getElementById("minibar_settledError").textContent = "";

    let bookingId = document.getElementById("checkout_booking_id").value.trim();
    let roomNumber = document.getElementById("checkout_room_number").value.trim();
    let keysReturned = document.querySelector('input[name="keys_returned"]');
    let minibarSettled = document.querySelector('input[name="minibar_settled"]');

    if (bookingId === "") {
        document.getElementById("checkout_booking_idError").textContent = "Active Booking ID is required.";
        isValid = false;
    }

    if (roomNumber === "") {
        document.getElementById("checkout_room_numberError").textContent = "Room Number is required.";
        isValid = false;
    }

    if (!keysReturned.checked) {
        document.getElementById("keys_returnedError").textContent = "Please confirm that the keycards have been returned.";
        isValid = false;
    }

    if (!minibarSettled.checked) {
        document.getElementById("minibar_settledError").textContent = "Please confirm minibar and damage clearance.";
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
