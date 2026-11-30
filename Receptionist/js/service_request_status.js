document.getElementById("receptionistForm").addEventListener("submit", function(event) {
    let isValid = true;


    document.getElementById("rec_req_idError").textContent = "";


    let requestId = document.getElementById("rec_req_id").value.trim();

    if (requestId === "") {
        document.getElementById("rec_req_idError").textContent = "Request Ticket ID is required.";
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
