document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("announceTitleError").textContent = "";
    document.getElementById("announceContentError").textContent = "";
    document.getElementById("validUntilError").textContent = "";

    let title = document.getElementById("announceTitle").value.trim();
    let content = document.getElementById("announceContent").value.trim();
    let validUntil = document.getElementById("validUntil").value;

    if (title === "") {
        document.getElementById("announceTitleError").textContent = "Announcement title is required.";
        isValid = false;
    }

    if (content === "") {
        document.getElementById("announceContentError").textContent = "Message content is required.";
        isValid = false;
    }

    if (validUntil !== "" && validUntil < new Date().toISOString().split("T")[0]) {
        document.getElementById("validUntilError").textContent = "Valid-until date cannot be in the past.";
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
