document.getElementById("housekeepingForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("nameError").textContent = "";
    document.getElementById("emailError").textContent = "";
    document.getElementById("phoneError").textContent = "";
    document.getElementById("new_passwordError").textContent = "";


    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let phone = document.getElementById("phone").value.trim();
    let password = document.getElementById("new_password").value;

    if (name === "") {
        document.getElementById("nameError").textContent = "Full name is required.";
        isValid = false;
    }

    if (email === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        document.getElementById("emailError").textContent = "Please enter a valid email address.";
        isValid = false;
    }

    if (phone === "" || !/^01[0-9]{9}$/.test(phone)) {
        document.getElementById("phoneError").textContent = "Enter a valid 11-digit Bangladesh phone number.";
        isValid = false;
    }

    if (password === "" || password.length < 8 || !/[@$]/.test(password)) {
        document.getElementById("new_passwordError").textContent = "Password must be at least 8 characters and contain @ or $.";
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }
});

document.getElementById("housekeepingForm").addEventListener("reset", function() {
    document.querySelectorAll(".error").forEach(function(error) {
        error.textContent = "";
    });
});
