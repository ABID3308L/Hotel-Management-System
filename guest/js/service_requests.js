const serviceRequestsForm = document.getElementById("service_requestsForm");
const serviceBookingIdInput = document.getElementById("booking id");

// Carry the selected booking ID into the Service Request form.
const savedServiceBookingId = sessionStorage.getItem("hotelRelexBookingId");
if (savedServiceBookingId && serviceBookingIdInput.value.trim() === "") {
    serviceBookingIdInput.value = savedServiceBookingId;
}

serviceRequestsForm.addEventListener("submit", function(event) {
    let isValid = true;

   
    document.getElementById("service_requests_bookingidError").textContent = "";
    document.getElementById("service_requests_servicetypeError").textContent = "";
    document.getElementById("service_requests_requestdetailsError").textContent = "";

    
    let bookingId = document.getElementById("booking id").value.trim();
    if (bookingId === "") {
        document.getElementById("service_requests_bookingidError").textContent = "Booking ID is required.";
        isValid = false;
    }

    
    let serviceType = document.getElementById("service type").value;
    if (serviceType === "") {
        document.getElementById("service_requests_servicetypeError").textContent = "Please select a service type.";
        isValid = false;
    }

    
    let requestDetails = document.getElementById("request details").value.trim();
    if (requestDetails === "") {
        document.getElementById("service_requests_requestdetailsError").textContent = "Request details are required.";
        isValid = false;
    }

    
    if (!isValid) {
        event.preventDefault();
    }
});

serviceRequestsForm.addEventListener("reset", function() {
    setTimeout(function() {
        document.getElementById("service_requests_bookingidError").textContent = "";
        document.getElementById("service_requests_servicetypeError").textContent = "";
        document.getElementById("service_requests_requestdetailsError").textContent = "";
    }, 0);
});
