document.getElementById("housekeepingForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("report_dateError").textContent = "";
    document.getElementById("tasks_assignedError").textContent = "";
    document.getElementById("completed_tasksError").textContent = "";
    document.getElementById("pending_tasksError").textContent = "";
    document.getElementById("rooms_readyError").textContent = "";


    let date = document.getElementById("report_date").value;
    let assigned = document.getElementById("tasks_assigned").value;
    let completed = document.getElementById("completed_tasks").value;
    let pending = document.getElementById("pending_tasks").value;
    let ready = document.getElementById("rooms_ready").value;

    if (date === "") {
        document.getElementById("report_dateError").textContent = "Please select the report date.";
        isValid = false;
    }

    if (assigned === "" || !Number.isInteger(Number(assigned)) || Number(assigned) < 0) {
        document.getElementById("tasks_assignedError").textContent = "Enter a valid number (0 or greater).";
        isValid = false;
    }

    if (completed === "" || !Number.isInteger(Number(completed)) || Number(completed) < 0) {
        document.getElementById("completed_tasksError").textContent = "Enter a valid number (0 or greater).";
        isValid = false;
    }

    if (pending === "" || !Number.isInteger(Number(pending)) || Number(pending) < 0) {
        document.getElementById("pending_tasksError").textContent = "Enter a valid number (0 or greater).";
        isValid = false;
    }

    if (ready === "" || !Number.isInteger(Number(ready)) || Number(ready) < 0) {
        document.getElementById("rooms_readyError").textContent = "Enter a valid number (0 or greater).";
        isValid = false;
    }

    if (assigned !== "" && completed !== "" && pending !== "" &&
        Number.isInteger(Number(assigned)) && Number.isInteger(Number(completed)) &&
        Number.isInteger(Number(pending)) && Number(completed) + Number(pending) !== Number(assigned)) {
        document.getElementById("pending_tasksError").textContent = "Completed tasks + pending tasks must equal tasks assigned.";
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
