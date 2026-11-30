document.getElementById("receptionistForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("checkin_booking_idError").textContent = "";
    document.getElementById("checkin_room_selectError").textContent = "";
    document.getElementById("id_verifiedError").textContent = "";

    
    let bookingId = document.getElementById("checkin_booking_id").value.trim();
    let room = document.getElementById("checkin_room_select").value;
    let idVerified = document.querySelector('input[name="id_verified"]');

    if (bookingId === "") {
        document.getElementById("checkin_booking_idError").textContent = "Booking ID is required.";
        isValid = false;
    }

    if (room === "") {
        document.getElementById("checkin_room_selectError").textContent = "Please select a room.";
        isValid = false;
    }

    if (!idVerified.checked) {
        document.getElementById("id_verifiedError").textContent = "Please verify the guest's physical ID or passport.";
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
