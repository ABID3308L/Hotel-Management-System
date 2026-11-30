
const roomInformation = {
    "Single Room": {
        price: 1500,
        capacity: 1,
        description: "A comfortable room suitable for one guest."
    },

    "Double Room": {
        price: 2500,
        capacity: 2,
        description: "A comfortable room with a double bed for two guests."
    },

    "Twin Room": {
        price: 2500,
        capacity: 2,
        description: "A comfortable room with two separate beds."
    },

    "Deluxe Room": {
        price: 3500,
        capacity: 2,
        description: "A spacious room with upgraded facilities for two guests."
    },

    "Suite Room": {
        price: 5000,
        capacity: 3,
        description: "A spacious suite with a separate living area."
    },

    "Family Room": {
        price: 6000,
        capacity: 4,
        description: "A large room suitable for family stays."
    }
};



const roomDetailsForm = document.getElementById("room_detailsForm");

const roomTypeInput = document.getElementById("room type");
const roomPriceInput = document.getElementById("room price");
const capacityInput = document.getElementById("capacity");
const roomDescriptionInput = document.getElementById("room description");



const roomTypeList = document.createElement("datalist");
roomTypeList.id = "roomTypeSuggestions";

const option1 = document.createElement("option");
option1.value = "Single Room";
roomTypeList.appendChild(option1);

const option2 = document.createElement("option");
option2.value = "Double Room";
roomTypeList.appendChild(option2);

const option3 = document.createElement("option");
option3.value = "Twin Room";
roomTypeList.appendChild(option3);

const option4 = document.createElement("option");
option4.value = "Deluxe Room";
roomTypeList.appendChild(option4);

const option5 = document.createElement("option");
option5.value = "Suite Room";
roomTypeList.appendChild(option5);

const option6 = document.createElement("option");
option6.value = "Family Room";
roomTypeList.appendChild(option6);

document.body.appendChild(roomTypeList);

roomTypeInput.setAttribute("list", "roomTypeSuggestions");
roomTypeInput.readOnly = false;
roomTypeInput.autocomplete = "off";



roomPriceInput.type = "number";
roomPriceInput.readOnly = true;

capacityInput.type = "number";
capacityInput.readOnly = true;



function updateRoomInformation() {

    const roomType = roomTypeInput.value.trim();

    if (roomInformation[roomType]) {

        roomTypeInput.value = roomType;

        roomPriceInput.value = roomInformation[roomType].price;

        capacityInput.value = roomInformation[roomType].capacity;

        roomDescriptionInput.value = roomInformation[roomType].description;

        sessionStorage.setItem("hotelRelexSelectedRoomType", roomType);

    } else {

        roomPriceInput.value = "";
        capacityInput.value = "";
        roomDescriptionInput.value = "";

        sessionStorage.removeItem("hotelRelexSelectedRoomType");
    }
}



roomTypeInput.addEventListener("input", updateRoomInformation);
roomTypeInput.addEventListener("change", updateRoomInformation);
roomTypeInput.addEventListener("blur", updateRoomInformation);



const previouslySelectedRoom = sessionStorage.getItem("hotelRelexSelectedRoomType");

if (previouslySelectedRoom && roomInformation[previouslySelectedRoom]) {

    roomTypeInput.value = previouslySelectedRoom;

    updateRoomInformation();
}



roomDetailsForm.addEventListener("submit", function(event) {

    event.preventDefault();

    const roomtypeError = document.getElementById("room_details_roomtypeError");
    const roompriceError = document.getElementById("room_details_roompriceError");
    const capacityError = document.getElementById("room_details_capacityError");
    const descriptionError = document.getElementById("room_details_roomdescriptionError");

    roomtypeError.innerHTML = "";
    roompriceError.innerHTML = "";
    capacityError.innerHTML = "";
    descriptionError.innerHTML = "";

    const roomtype = roomTypeInput.value.trim();
    const roomprice = roomPriceInput.value;
    const roomCapacity = capacityInput.value;
    const roomdescription = roomDescriptionInput.value.trim();

    let flag = true;

    if (roomtype === "" || !roomInformation[roomtype]) {

        roomtypeError.innerHTML = "Please enter a valid room type.";
        flag = false;
    }

    if (roomprice === "" || Number(roomprice) <= 0) {

        roompriceError.innerHTML = "Room price must be a valid number.";
        flag = false;
    }

    if (roomCapacity === "" || Number(roomCapacity) <= 0 ||
        !Number.isInteger(Number(roomCapacity))) {

        capacityError.innerHTML = "Capacity must be a valid number.";
        flag = false;
    }

    if (roomdescription === "") {

        descriptionError.innerHTML = "Room description is required.";
        flag = false;
    }

    if (flag === true) {

        roomDetailsForm.submit();
    }

});



roomDetailsForm.addEventListener("reset", function() {

    sessionStorage.removeItem("hotelRelexSelectedRoomType");
    sessionStorage.removeItem("hotelRelexNumberOfGuests");

    setTimeout(function() {

        roomTypeInput.value = "";
        roomPriceInput.value = "";
        capacityInput.value = "";
        roomDescriptionInput.value = "";

        document.getElementById("room_details_roomtypeError").innerHTML = "";
        document.getElementById("room_details_roompriceError").innerHTML = "";
        document.getElementById("room_details_capacityError").innerHTML = "";
        document.getElementById("room_details_roomdescriptionError").innerHTML = "";

    }, 0);

});
