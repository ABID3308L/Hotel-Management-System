document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("admin_guest_nameError").textContent = "";
    document.getElementById("admin_guest_usernameError").textContent = "";
    document.getElementById("admin_guest_emailError").textContent = "";
    document.getElementById("admin_guest_phoneError").textContent = "";
    document.getElementById("admin_guest_nationalityError").textContent = "";
    document.getElementById("admin_guest_nidError").textContent = "";
    document.getElementById("admin_guest_passwordError").textContent = "";

    let name = document.getElementById("admin_guest_name").value.trim();
    let username = document.getElementById("admin_guest_username").value.trim();
    let email = document.getElementById("admin_guest_email").value.trim();
    let phone = document.getElementById("admin_guest_phone").value.trim();
    let nationality = document.getElementById("admin_guest_nationality").value.trim();
    let nid = document.getElementById("admin_guest_nid").value.trim();
    let password = document.getElementById("admin_guest_password").value;

    if (name === "") {
        document.getElementById("admin_guest_nameError").textContent = "Name is required.";
        isValid = false;
    }

    if (username === "") {
        document.getElementById("admin_guest_usernameError").textContent = "Username is required.";
        isValid = false;
    }

    if (email === "" || !email.includes("@")) {
        document.getElementById("admin_guest_emailError").textContent = "Valid email with '@' is required.";
        isValid = false;
    }

    if (phone === "" || !/^01[0-9]{9}$/.test(phone)) {
        document.getElementById("admin_guest_phoneError").textContent = "Enter a valid 11-digit Bangladesh phone number.";
        isValid = false;
    }

    if (nationality === "") {
        document.getElementById("admin_guest_nationalityError").textContent = "Nationality is required.";
        isValid = false;
    }

    if (nid === "") {
        document.getElementById("admin_guest_nidError").textContent = "National ID is required.";
        isValid = false;
    }

    if (password === "" || password.length < 8 || !/[@$]/.test(password)) {
        document.getElementById("admin_guest_passwordError").textContent = "Password must be at least 8 characters and contain @ or $.";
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
