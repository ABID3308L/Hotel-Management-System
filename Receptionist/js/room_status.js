document.getElementById("receptionistForm").addEventListener("submit", function(event) {
    let isValid = true;

    
    document.getElementById("status_room_idError").textContent = "";
    document.getElementById("new_room_statusError").textContent = "";

   
    let room = document.getElementById("status_room_id").value;
    let status = document.getElementById("new_room_status").value;

    if (room === "") {
        document.getElementById("status_room_idError").textContent = "Please select a room.";
        isValid = false;
    }

    if (status === "") {
        document.getElementById("new_room_statusError").textContent = "Please select a room status.";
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
