const roomSearchForm = document.getElementById("room_searchForm");
const roomTypeSelect = document.getElementById("roomType");
const numberOfGuestsInput = document.getElementById("numberOfGuests");


function saveSelectedRoom() {
    if (roomTypeSelect.value !== "") {
        sessionStorage.setItem("hotelRelexSelectedRoomType", roomTypeSelect.value);
    } else {
        sessionStorage.removeItem("hotelRelexSelectedRoomType");
    }

    sessionStorage.setItem("hotelRelexNumberOfGuests", numberOfGuestsInput.value);
    sessionStorage.setItem("hotelRelexCheckInDate", document.getElementById("checkInDate").value);
    sessionStorage.setItem("hotelRelexCheckOutDate", document.getElementById("checkOutDate").value);
}

roomTypeSelect.addEventListener("change", saveSelectedRoom);
numberOfGuestsInput.addEventListener("input", saveSelectedRoom);
document.getElementById("checkInDate").addEventListener("change", saveSelectedRoom);
document.getElementById("checkOutDate").addEventListener("change", saveSelectedRoom);

roomSearchForm.addEventListener("submit", function(event) {
    let isValid = true;

    
    document.getElementById("room_search_checkInDateError").textContent = "";
    document.getElementById("room_search_checkOutDateError").textContent = "";
    document.getElementById("room_search_numberOfGuestsError").textContent = "";
    document.getElementById("room_search_roomTypeError").textContent = "";

    
    let checkInDate = document.getElementById("checkInDate").value;
    let checkOutDate = document.getElementById("checkOutDate").value;
    let numberOfGuests = numberOfGuestsInput.value;
    let roomType = roomTypeSelect.value;

    
    if (checkInDate === "") {
        document.getElementById("room_search_checkInDateError").textContent = "Check in date is required.";
        isValid = false;
    }

    
    if (checkOutDate === "") {
        document.getElementById("room_search_checkOutDateError").textContent = "Check out date is required.";
        isValid = false;
    } else if (checkInDate !== "" && checkOutDate <= checkInDate) {
        document.getElementById("room_search_checkOutDateError").textContent = "Check out date must be after check in date.";
        isValid = false;
    }

    if (numberOfGuests === "" || !Number.isInteger(Number(numberOfGuests)) || Number(numberOfGuests) < 1) {
        document.getElementById("room_search_numberOfGuestsError").textContent = "Number of guests must be at least 1.";
        isValid = false;
    }

    
    if (roomType === "") {
        document.getElementById("room_search_roomTypeError").textContent = "Please select a room type.";
        isValid = false;
    }

    
    if (!isValid) {
        event.preventDefault();
    } else {
        saveSelectedRoom();
        // If JavaScript validation passes, the form is submitted to PHP.
    }
});

roomSearchForm.addEventListener("reset", function() {
    sessionStorage.removeItem("hotelRelexSelectedRoomType");
    sessionStorage.removeItem("hotelRelexNumberOfGuests");
    sessionStorage.removeItem("hotelRelexCheckInDate");
    sessionStorage.removeItem("hotelRelexCheckOutDate");

    setTimeout(function() {
        document.getElementById("room_search_checkInDateError").textContent = "";
        document.getElementById("room_search_checkOutDateError").textContent = "";
        document.getElementById("room_search_numberOfGuestsError").textContent = "";
        document.getElementById("room_search_roomTypeError").textContent = "";
    }, 0);
});
