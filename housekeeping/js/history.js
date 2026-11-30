document.getElementById("housekeepingForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("room_numberError").textContent = "";
    document.getElementById("task_typeError").textContent = "";
    document.getElementById("scheduled_dateError").textContent = "";
    document.getElementById("priorityError").textContent = "";
    document.getElementById("statusError").textContent = "";


    let room = document.getElementById("room_number").value.trim();
    let taskType = document.getElementById("task_type").value;
    let date = document.getElementById("scheduled_date").value;
    let priority = document.getElementById("priority").value;
    let status = document.getElementById("status").value;

    if (room === "") {
        document.getElementById("room_numberError").textContent = "Room number is required.";
        isValid = false;
    }

    if (date === "") {
        document.getElementById("scheduled_dateError").textContent = "Please select a scheduled date.";
        isValid = false;
    }


    if (taskType !== "" && priority === "" && status === "") {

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
