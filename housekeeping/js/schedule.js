document.getElementById("housekeepingForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("schedule_dateError").textContent = "";
    document.getElementById("room_numberError").textContent = "";
    document.getElementById("guest_nameError").textContent = "";
    document.getElementById("checkout_timeError").textContent = "";
    document.getElementById("checkin_timeError").textContent = "";
    document.getElementById("cleaning_statusError").textContent = "";


    let date = document.getElementById("schedule_date").value;
    let room = document.getElementById("room_number").value.trim();
    let guest = document.getElementById("guest_name").value.trim();
    let checkout = document.getElementById("checkout_time").value;
    let checkin = document.getElementById("checkin_time").value;
    let cleaningStatus = document.getElementById("cleaning_status").value;

    if (date === "") {
        document.getElementById("schedule_dateError").textContent = "Please select the schedule date.";
        isValid = false;
    }

    if (room === "") {
        document.getElementById("room_numberError").textContent = "Room number is required.";
        isValid = false;
    }

    if (guest === "") {
        document.getElementById("guest_nameError").textContent = "Guest name is required.";
        isValid = false;
    }

    if (checkout === "") {
        document.getElementById("checkout_timeError").textContent = "Please enter check-out time.";
        isValid = false;
    }

    if (checkin === "") {
        document.getElementById("checkin_timeError").textContent = "Please enter check-in time.";
        isValid = false;
    }

    if (checkout !== "" && checkin !== "" && checkin <= checkout) {
        document.getElementById("checkin_timeError").textContent = "Check-in time must be later than check-out time.";
        isValid = false;
    }

    if (cleaningStatus === "") {
        document.getElementById("cleaning_statusError").textContent = "Please select cleaning status.";
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }
});

document.getElementById("housekeepingForm").addEventListener("reset", function() {
    document.querySelectorAll(".error").forEach(function(error) {
        error.textContent = "";
    });
});
