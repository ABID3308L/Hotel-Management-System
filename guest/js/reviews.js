document.getElementById("reviewsForm").addEventListener("submit", function(event) {
    let isValid = true;

    
    document.getElementById("reviews_bookingidError").textContent = "";
    document.getElementById("reviews_ratingError").textContent = "";
    document.getElementById("reviews_yourreviewError").textContent = "";

    
    let bookingId = document.getElementById("booking id").value.trim();
    if (bookingId === "") {
        document.getElementById("reviews_bookingidError").textContent = "Booking ID is required.";
        isValid = false;
    }

    
    let rating = document.getElementById("rating").value;
    if (rating === "" || !Number.isInteger(Number(rating)) || Number(rating) < 1 || Number(rating) > 5) {
        document.getElementById("reviews_ratingError").textContent = "Rating must be an integer between 1 and 5.";
        isValid = false;
    }

    
    let review = document.getElementById("your review").value.trim();
    if (review === "") {
        document.getElementById("reviews_yourreviewError").textContent = "Your review is required.";
        isValid = false;
    }

    
    if (!isValid) {
        event.preventDefault();
    }
});

document.getElementById("reviewsForm").addEventListener("reset", function() {
    setTimeout(function() {
        document.getElementById("reviews_bookingidError").textContent = "";
        document.getElementById("reviews_ratingError").textContent = "";
        document.getElementById("reviews_yourreviewError").textContent = "";
    }, 0);
});
