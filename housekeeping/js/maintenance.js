document.getElementById("housekeepingForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("room_idError").textContent = "";
    document.getElementById("severityError").textContent = "";
    document.getElementById("descriptionError").textContent = "";


    let room = document.getElementById("room_id").value;
    let severity = document.getElementById("severity").value;
    let description = document.getElementById("description").value.trim();

    if (room === "") {
        document.getElementById("room_idError").textContent = "Please select a room.";
        isValid = false;
    }

    if (severity === "") {
        document.getElementById("severityError").textContent = "Please select defect severity.";
        isValid = false;
    }

    if (description === "") {
        document.getElementById("descriptionError").textContent = "Please describe the maintenance issue.";
        isValid = false;
    } else if (description.length > 500) {
        document.getElementById("descriptionError").textContent = "Description must be 500 characters or fewer.";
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
