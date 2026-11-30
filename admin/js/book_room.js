document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("admin_guest_idError").textContent = "";
    document.getElementById("admin_room_type_idError").textContent = "";
    document.getElementById("admin_room_idError").textContent = "";
    document.getElementById("admin_checkin_dateError").textContent = "";
    document.getElementById("admin_checkout_dateError").textContent = "";
    document.getElementById("admin_num_guestsError").textContent = "";
    document.getElementById("admin_total_priceError").textContent = "";

    let guest = document.getElementById("admin_guest_id").value;
    let roomType = document.getElementById("admin_room_type_id").value;
    let room = document.getElementById("admin_room_id").value;
    let checkin = document.getElementById("admin_checkin_date").value;
    let checkout = document.getElementById("admin_checkout_date").value;
    let guests = document.getElementById("admin_num_guests").value;
    let price = document.getElementById("admin_total_price").value;

    if (guest === "") {
        document.getElementById("admin_guest_idError").textContent = "Please select a guest.";
        isValid = false;
    }

    if (roomType === "") {
        document.getElementById("admin_room_type_idError").textContent = "Please select a room type.";
        isValid = false;
    }

    if (room === "") {
        document.getElementById("admin_room_idError").textContent = "Please select a room.";
        isValid = false;
    }

    if (checkin === "") {
        document.getElementById("admin_checkin_dateError").textContent = "Check-in date is required.";
        isValid = false;
    }

    if (checkout === "") {
        document.getElementById("admin_checkout_dateError").textContent = "Check-out date is required.";
        isValid = false;
    }

    if (checkin !== "" && checkout !== "" && checkout <= checkin) {
        document.getElementById("admin_checkout_dateError").textContent = "Check-out must be after check-in.";
        isValid = false;
    }

    if (guests === "" || !Number.isInteger(Number(guests)) || Number(guests) < 1) {
        document.getElementById("admin_num_guestsError").textContent = "Guest count must be at least 1.";
        isValid = false;
    }

    if (price === "" || !Number.isFinite(Number(price)) || Number(price) <= 0) {
        document.getElementById("admin_total_priceError").textContent = "Total price must be greater than 0.";
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }
});

document.getElementById("adminForm").addEventListener("reset", function() {
    document.querySelectorAll(".error").forEach(function(error) {
        error.textContent = "";
    });
});

document.querySelectorAll('input[type="number"][min]').forEach(function(input) {
    input.addEventListener("change", function() {
        if (input.value !== "" && Number(input.value) < Number(input.min)) {
            input.value = input.min;
        }
    });
});
