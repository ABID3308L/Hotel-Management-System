document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("ruleLabelError").textContent = "";
    document.getElementById("applyRoomTypeError").textContent = "";
    document.getElementById("pricingStartDateError").textContent = "";
    document.getElementById("pricingEndDateError").textContent = "";
    document.getElementById("pricePerNightError").textContent = "";

    let ruleLabel = document.getElementById("ruleLabel").value.trim();
    let roomType = document.getElementById("applyRoomType").value;
    let startDate = document.getElementById("pricingStartDate").value;
    let endDate = document.getElementById("pricingEndDate").value;
    let price = document.getElementById("pricePerNight").value;

    if (ruleLabel === "") {
        document.getElementById("ruleLabelError").textContent = "Rule label is required.";
        isValid = false;
    }

    if (roomType === "") {
        document.getElementById("applyRoomTypeError").textContent = "Please select a room type.";
        isValid = false;
    }

    if (startDate === "") {
        document.getElementById("pricingStartDateError").textContent = "Start date is required.";
        isValid = false;
    }

    if (endDate === "") {
        document.getElementById("pricingEndDateError").textContent = "End date is required.";
        isValid = false;
    }

    if (startDate !== "" && endDate !== "" && endDate < startDate) {
        document.getElementById("pricingEndDateError").textContent = "End date must be on or after start date.";
        isValid = false;
    }

    if (price === "" || !Number.isFinite(Number(price)) || Number(price) <= 0) {
        document.getElementById("pricePerNightError").textContent = "Special price must be greater than 0.";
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
