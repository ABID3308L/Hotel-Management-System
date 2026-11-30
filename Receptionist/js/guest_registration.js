document.getElementById("receptionistForm").addEventListener("submit", function(event) {
    let isValid = true;

   
    document.getElementById("nameError").textContent = "";
    document.getElementById("emailError").textContent = "";
    document.getElementById("usernameError").textContent = "";
    document.getElementById("phoneError").textContent = "";
    document.getElementById("nationalityError").textContent = "";
    document.getElementById("nidError").textContent = "";

    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let username = document.getElementById("username").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let nationality = document.getElementById("nationality").value.trim();
    let nid = document.getElementById("nid").value.trim();

    if (name === "") {
        document.getElementById("nameError").textContent = "Full name is required.";
        isValid = false;
    }

    if (email === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById("emailError").textContent = "Please enter a valid email address.";
        isValid = false;
    }

    if (username === "") {
        document.getElementById("usernameError").textContent = "Portal username is required.";
        isValid = false;
    }

    if (phone === "" || !/^01[0-9]{9}$/.test(phone)) {
        document.getElementById("phoneError").textContent = "Enter a valid 11-digit Bangladesh phone number.";
        isValid = false;
    }

    if (nationality === "") {
        document.getElementById("nationalityError").textContent = "Nationality is required.";
        isValid = false;
    }

    if (nid === "") {
        document.getElementById("nidError").textContent = "National ID or Passport is required.";
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }
});

document.getElementById("receptionistForm").addEventListener("reset", function() {
    document.querySelectorAll(".validation-error").forEach(function(error) {
        error.textContent = "";
    });
});
