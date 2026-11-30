document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("roomNumberError").textContent = "";
    document.getElementById("floorError").textContent = "";
    document.getElementById("roomTypeError").textContent = "";

    let roomNumber = document.getElementById("roomNumber").value.trim();
    let floor = document.getElementById("floor").value;
    let roomType = document.getElementById("roomType").value;

    if (roomNumber === "") {
        document.getElementById("roomNumberError").textContent = "Room number is required.";
        isValid = false;
    }

    if (floor === "" || !Number.isInteger(Number(floor)) || Number(floor) < 0) {
        document.getElementById("floorError").textContent = "Enter a valid floor number.";
        isValid = false;
    }

    if (roomType === "") {
        document.getElementById("roomTypeError").textContent = "Please select a room type.";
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
