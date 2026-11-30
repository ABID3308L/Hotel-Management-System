document.getElementById("housekeepingForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("room_idError").textContent = "";
    document.getElementById("task_typeError").textContent = "";
    document.getElementById("priorityError").textContent = "";
    document.getElementById("scheduled_dateError").textContent = "";


    let room = document.getElementById("room_id").value;
    let taskType = document.getElementById("task_type").value;
    let priority = document.getElementById("priority").value;
    let date = document.getElementById("scheduled_date").value;

    if (room === "") {
        document.getElementById("room_idError").textContent = "Please select a room.";
        isValid = false;
    }

    if (taskType === "") {
        document.getElementById("task_typeError").textContent = "Please select a task type.";
        isValid = false;
    }

    if (priority === "") {
        document.getElementById("priorityError").textContent = "Please select task priority.";
        isValid = false;
    }

    if (date === "") {
        document.getElementById("scheduled_dateError").textContent = "Please select the scheduled date.";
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
