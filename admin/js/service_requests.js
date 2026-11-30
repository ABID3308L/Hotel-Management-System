document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("requestCategoryError").textContent = "";
    document.getElementById("serviceTypeError").textContent = "";
    document.getElementById("severityError").textContent = "";
    document.getElementById("adminReqRoomIdError").textContent = "";
    document.getElementById("reportedByError").textContent = "";
    document.getElementById("requestDescriptionError").textContent = "";

    let category = document.getElementById("requestCategory").value;
    let serviceType = document.getElementById("serviceType").value;
    let severity = document.getElementById("severity").value;
    let room = document.getElementById("adminReqRoomId").value;
    let reportedBy = document.getElementById("reportedBy").value;
    let description = document.getElementById("requestDescription").value.trim();

    if (category === "") {
        document.getElementById("requestCategoryError").textContent = "Please select a category.";
        isValid = false;
    }

    if (serviceType === "") {
        document.getElementById("serviceTypeError").textContent = "Please select a service type.";
        isValid = false;
    }

    if (severity === "") {
        document.getElementById("severityError").textContent = "Please select severity.";
        isValid = false;
    }

    if (room === "") {
        document.getElementById("adminReqRoomIdError").textContent = "Please select a room.";
        isValid = false;
    }

    if (reportedBy === "") {
        document.getElementById("reportedByError").textContent = "Please select who reported the issue.";
        isValid = false;
    }

    if (description === "") {
        document.getElementById("requestDescriptionError").textContent = "Description is required.";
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
