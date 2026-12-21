const bookingDetailsForm = document.getElementById("booking_detailsForm");

if (bookingDetailsForm) {
    const roomInformation = {
        "Single Room": { price: 1500, capacity: 1 },
        "Double Room": { price: 2500, capacity: 2 },
        "Twin Room": { price: 2500, capacity: 2 },
        "Deluxe Room": { price: 3500, capacity: 2 },
        "Suite Room": { price: 5000, capacity: 3 },
        "Family Room": { price: 6000, capacity: 4 }
    };

    const roomTypeInput = document.getElementById("room_type");
    const checkInInput = document.getElementById("check_in_date");
    const checkOutInput = document.getElementById("check_out_date");
    const guestsInput = document.getElementById("number_of_guests");
    const totalAmountInput = document.getElementById("total_amount");

    function calculateTotalAmount() {
        const room = roomInformation[roomTypeInput.value.trim()];
        if (!room || !checkInInput.value || !checkOutInput.value) {
            totalAmountInput.value = "";
            return;
        }

        const startDate = new Date(checkInInput.value + "T00:00:00");
        const endDate = new Date(checkOutInput.value + "T00:00:00");
        const nights = Math.round((endDate - startDate) / 86400000);

        totalAmountInput.value = nights > 0
            ? (room.price * nights).toLocaleString("en-BD") + " BDT"
            : "";
    }

    calculateTotalAmount();

    bookingDetailsForm.addEventListener("submit", function(event) {
        let isValid = true;
        const room = roomInformation[roomTypeInput.value.trim()];

        document.getElementById("booking_details_roomtypeError").textContent = "";
        document.getElementById("booking_details_checkindateError").textContent = "";
        document.getElementById("booking_details_checkoutdateError").textContent = "";
        document.getElementById("booking_details_numberofguestsError").textContent = "";
        document.getElementById("booking_details_totalamountError").textContent = "";

        if (!room) {
            document.getElementById("booking_details_roomtypeError").textContent = "Please select a room from Room Search.";
            isValid = false;
        }

        if (!checkInInput.value) {
            document.getElementById("booking_details_checkindateError").textContent = "Check-in date is required.";
            isValid = false;
        }

        if (!checkOutInput.value || (checkInInput.value && checkOutInput.value <= checkInInput.value)) {
            document.getElementById("booking_details_checkoutdateError").textContent = "Check-out date must be after check-in date.";
            isValid = false;
        }

        const guestCount = Number(guestsInput.value);
        if (!Number.isInteger(guestCount) || guestCount < 1 || (room && guestCount > room.capacity)) {
            document.getElementById("booking_details_numberofguestsError").textContent = "Guest count is outside this room's capacity.";
            isValid = false;
        }

        calculateTotalAmount();
        if (!totalAmountInput.value) {
            document.getElementById("booking_details_totalamountError").textContent = "Total amount cannot be calculated. Check the selected dates.";
            isValid = false;
        }

        if (!isValid) {
            event.preventDefault();
        }
    });
}
