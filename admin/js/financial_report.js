document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("financeStartDateError").textContent = "";
    document.getElementById("financeEndDateError").textContent = "";

    let period = document.getElementById("financePeriod").value;
    let startDate = document.getElementById("financeStartDate").value;
    let endDate = document.getElementById("financeEndDate").value;

    if (period === "custom") {
        if (startDate === "") {
            document.getElementById("financeStartDateError").textContent = "Please select a start date.";
            isValid = false;
        }

        if (endDate === "") {
            document.getElementById("financeEndDateError").textContent = "Please select an end date.";
            isValid = false;
        }

        if (startDate !== "" && endDate !== "" && endDate < startDate) {
            document.getElementById("financeEndDateError").textContent = "End date must be on or after start date.";
            isValid = false;
        }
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
