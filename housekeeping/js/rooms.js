document.getElementById("housekeepingForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("room_numberError").textContent = "";
    document.getElementById("room_typeError").textContent = "";
    document.getElementById("room_statusError").textContent = "";
    document.getElementById("cleaning_statusError").textContent = "";


    let room = document.getElementById("room_number").value.trim();
    let roomType = document.getElementById("room_type").value;
    let roomStatus = document.getElementById("room_status").value;
    let cleaningStatus = document.getElementById("cleaning_status").value;

    if (room === "") {
        document.getElementById("room_numberError").textContent = "Room number is required.";
        isValid = false;
    }

    if (roomType === "") {
        document.getElementById("room_typeError").textContent = "Please select a room type.";
        isValid = false;
    }

    if (roomStatus === "") {
        document.getElementById("room_statusError").textContent = "Please select a room status.";
        isValid = false;
    }

    if (cleaningStatus === "") {
        document.getElementById("cleaning_statusError").textContent = "Please select a cleaning status.";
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
