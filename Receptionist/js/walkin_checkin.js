document.getElementById("receptionistForm").addEventListener("submit", function(event) {
    let isValid = true;

    
    document.querySelectorAll(".validation-error").forEach(function(error) {
        error.textContent = "";
    });

    
    let name = document.getElementById("walkin_name").value.trim();
    let email = document.getElementById("walkin_email").value.trim();
    let phone = document.getElementById("walkin_phone").value.trim();
    let nid = document.getElementById("walkin_nid").value.trim();
    let nationality = document.getElementById("walkin_nationality").value.trim();
    let username = document.getElementById("walkin_username").value.trim();
    let checkin = document.getElementById("walkin_checkin").value;
    let checkout = document.getElementById("walkin_checkout").value;
    let guests = document.getElementById("walkin_guests").value;
    let roomType = document.getElementById("walkin_room_type").value;
    let room = document.getElementById("walkin_room").value;

    if (name === "") {
        document.getElementById("walkin_nameError").textContent = "Guest full name is required.";
        isValid = false;
    }

    if (email === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById("walkin_emailError").textContent = "Please enter a valid email address.";
        isValid = false;
    }

    if (phone === "" || !/^01[0-9]{9}$/.test(phone)) {
        document.getElementById("walkin_phoneError").textContent = "Enter a valid 11-digit Bangladesh phone number.";
        isValid = false;
    }

    if (nid === "") {
        document.getElementById("walkin_nidError").textContent = "National ID or Passport is required.";
        isValid = false;
    }

    if (nationality === "") {
        document.getElementById("walkin_nationalityError").textContent = "Nationality is required.";
        isValid = false;
    }

    if (username === "") {
        document.getElementById("walkin_usernameError").textContent = "Guest portal username is required.";
        isValid = false;
    }

    if (checkin === "") {
        document.getElementById("walkin_checkinError").textContent = "Please select a check-in date.";
        isValid = false;
    }

    if (checkout === "") {
        document.getElementById("walkin_checkoutError").textContent = "Please select a check-out date.";
        isValid = false;
    }

    if (checkin !== "" && checkout !== "" && checkout <= checkin) {
        document.getElementById("walkin_checkoutError").textContent = "Check-out date must be after check-in date.";
        isValid = false;
    }

    if (guests === "" || !Number.isInteger(Number(guests)) || Number(guests) < 1) {
        document.getElementById("walkin_guestsError").textContent = "Guest count must be a whole number starting from 1.";
        isValid = false;
    }

    if (roomType === "") {
        document.getElementById("walkin_room_typeError").textContent = "Please select a room type.";
        isValid = false;
    }

    if (room === "") {
        document.getElementById("walkin_roomError").textContent = "Please select an available physical room.";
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
