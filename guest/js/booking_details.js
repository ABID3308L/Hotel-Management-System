const bookingDetailsForm = document.getElementById("booking_detailsForm");

const bookingRoomInformation = {
    "Single Room": { price: 1500, capacity: 1 },
    "Double Room": { price: 2500, capacity: 2 },
    "Twin Room": { price: 2500, capacity: 2 },
    "Deluxe Room": { price: 3500, capacity: 2 },
    "Suite Room": { price: 5000, capacity: 3 },
    "Family Room": { price: 6000, capacity: 4 }
};

const bookingIdInput = document.getElementById("booking id");
const roomTypeInput = document.getElementById("room type");
const checkInInput = document.getElementById("check in date");
const checkOutInput = document.getElementById("check out date");
const guestsInput = document.getElementById("number of guests");
const totalAmountInput = document.getElementById("total amount");
const bookingStatusSelect = document.getElementById("booking status");

guestsInput.min = "1";
guestsInput.step = "1";
totalAmountInput.readOnly = true;


const savedRoomType = sessionStorage.getItem("hotelRelexSelectedRoomType");
const savedGuestCount = sessionStorage.getItem("hotelRelexNumberOfGuests");

if (savedRoomType && !roomTypeInput.value) {
    roomTypeInput.value = savedRoomType;
}
if (savedGuestCount && Number(savedGuestCount) >= 1) {
    guestsInput.value = savedGuestCount;
}

function getRoomInformation() {
    const typedRoom = roomTypeInput.value.trim().toLowerCase();
    const roomName = Object.keys(bookingRoomInformation).find(function(name) {
        return name.toLowerCase() === typedRoom;
    });
    return roomName ? bookingRoomInformation[roomName] : null;
}

function calculateTotalAmount() {
    const room = getRoomInformation();
    const checkIn = checkInInput.value;
    const checkOut = checkOutInput.value;

    if (!room || !checkIn || !checkOut) {
        totalAmountInput.value = "";
        return;
    }

    const startDate = new Date(checkIn + "T00:00:00");
    const endDate = new Date(checkOut + "T00:00:00");
    const nights = Math.round((endDate - startDate) / 86400000);

    if (nights <= 0) {
        totalAmountInput.value = "";
        return;
    }

    totalAmountInput.value = (room.price * nights).toLocaleString("en-BD") + " BDT";
}

function validateGuestCount() {
    const guests = Number(guestsInput.value);
    const room = getRoomInformation();
    guestsInput.setCustomValidity("");

    if (guestsInput.value === "" || !Number.isInteger(guests) || guests < 1) {
        guestsInput.setCustomValidity("Number of guests must be at least 1.");
        return false;
    }

    if (room && guests > room.capacity) {
        guestsInput.setCustomValidity("This room can accommodate maximum " + room.capacity + " guest(s).");
        return false;
    }

    return true;
}

roomTypeInput.addEventListener("input", function() {
    validateGuestCount();
    calculateTotalAmount();
});
guestsInput.addEventListener("input", validateGuestCount);
checkInInput.addEventListener("change", calculateTotalAmount);
checkOutInput.addEventListener("change", calculateTotalAmount);


calculateTotalAmount();

bookingDetailsForm.addEventListener("submit", function(event) {
    let isValid = true;

    
    document.getElementById("booking_details_bookingidError").textContent = "";
    document.getElementById("booking_details_roomtypeError").textContent = "";
    document.getElementById("booking_details_checkindateError").textContent = "";
    document.getElementById("booking_details_checkoutdateError").textContent = "";
    document.getElementById("booking_details_numberofguestsError").textContent = "";
    document.getElementById("booking_details_totalamountError").textContent = "";
    document.getElementById("booking_details_bookingstatusError").textContent = "";

    
    let bookingId = bookingIdInput.value.trim();
    if (bookingId === "") {
        document.getElementById("booking_details_bookingidError").textContent = "Booking ID is required.";
        isValid = false;
    }

    
    let roomType = roomTypeInput.value.trim();
    let room = getRoomInformation();
    if (roomType === "" || !room) {
        document.getElementById("booking_details_roomtypeError").textContent = "Please enter a valid room type.";
        isValid = false;
    }

    
    let checkIn = checkInInput.value;
    if (checkIn === "") {
        document.getElementById("booking_details_checkindateError").textContent = "Check in date is required.";
        isValid = false;
    }

    
    let checkOut = checkOutInput.value;
    if (checkOut === "") {
        document.getElementById("booking_details_checkoutdateError").textContent = "Check out date is required.";
        isValid = false;
    } else if (checkIn !== "" && checkOut <= checkIn) {
        document.getElementById("booking_details_checkoutdateError").textContent = "Check out date must be after check in date.";
        isValid = false;
    }

    
    let guests = guestsInput.value;
    if (guests === "" || !Number.isInteger(Number(guests)) || Number(guests) < 1) {
        document.getElementById("booking_details_numberofguestsError").textContent = "Number of guests must be at least 1.";
        isValid = false;
    } else if (room && Number(guests) > room.capacity) {
        document.getElementById("booking_details_numberofguestsError").textContent = "This room can accommodate maximum " + room.capacity + " guest(s).";
        isValid = false;
    }

   
    calculateTotalAmount();
    if (totalAmountInput.value === "") {
        document.getElementById("booking_details_totalamountError").textContent = "Total amount cannot be calculated. Check room type and dates.";
        isValid = false;
    }

    
    let bookingStatus = bookingStatusSelect.value;
    if (bookingStatus === "") {
        document.getElementById("booking_details_bookingstatusError").textContent = "Please select booking status.";
        isValid = false;
    }

    
    if (!isValid) {
        event.preventDefault();
    }
});

bookingDetailsForm.addEventListener("reset", function() {
    sessionStorage.removeItem("hotelRelexSelectedRoomType");
    sessionStorage.removeItem("hotelRelexNumberOfGuests");

    setTimeout(function() {
        document.getElementById("booking_details_bookingidError").textContent = "";
        document.getElementById("booking_details_roomtypeError").textContent = "";
        document.getElementById("booking_details_checkindateError").textContent = "";
        document.getElementById("booking_details_checkoutdateError").textContent = "";
        document.getElementById("booking_details_numberofguestsError").textContent = "";
        document.getElementById("booking_details_totalamountError").textContent = "";
        document.getElementById("booking_details_bookingstatusError").textContent = "";
        totalAmountInput.value = "";
        guestsInput.setCustomValidity("");
    }, 0);
});
