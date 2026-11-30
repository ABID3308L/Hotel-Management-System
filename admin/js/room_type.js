document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("typeNameError").textContent = "";
    document.getElementById("basePriceError").textContent = "";
    document.getElementById("maxGuestsError").textContent = "";

    let typeName = document.getElementById("typeName").value.trim();
    let basePrice = document.getElementById("basePrice").value;
    let maxGuests = document.getElementById("maxGuests").value;

    if (typeName === "") {
        document.getElementById("typeNameError").textContent = "Room type name is required.";
        isValid = false;
    }

    if (basePrice === "" || !Number.isFinite(Number(basePrice)) || Number(basePrice) <= 0) {
        document.getElementById("basePriceError").textContent = "Base price must be greater than 0.";
        isValid = false;
    }

    if (maxGuests === "" || !Number.isInteger(Number(maxGuests)) || Number(maxGuests) < 1) {
        document.getElementById("maxGuestsError").textContent = "Maximum guests must be at least 1.";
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
