document.getElementById("adminForm").addEventListener("submit", function(event) {
    let isValid = true;

    document.getElementById("staffFullNameError").textContent = "";
    document.getElementById("staffUsernameError").textContent = "";
    document.getElementById("staffEmailError").textContent = "";
    document.getElementById("staffPhoneError").textContent = "";
    document.getElementById("staffRoleError").textContent = "";
    document.getElementById("staffPasswordError").textContent = "";

    let name = document.getElementById("staffFullName").value.trim();
    let username = document.getElementById("staffUsername").value.trim();
    let email = document.getElementById("staffEmail").value.trim();
    let phone = document.getElementById("staffPhone").value.trim();
    let role = document.getElementById("staffRole").value;
    let password = document.getElementById("staffPassword").value;

    if (name === "") {
        document.getElementById("staffFullNameError").textContent = "Full name is required.";
        isValid = false;
    }

    if (username === "") {
        document.getElementById("staffUsernameError").textContent = "Username is required.";
        isValid = false;
    }

    if (email === "" || !email.includes("@")) {
        document.getElementById("staffEmailError").textContent = "Valid email with '@' is required.";
        isValid = false;
    }

    if (phone === "" || !/^01[0-9]{9}$/.test(phone)) {
        document.getElementById("staffPhoneError").textContent = "Enter a valid 11-digit Bangladesh phone number.";
        isValid = false;
    }

    if (role === "") {
        document.getElementById("staffRoleError").textContent = "Please select a role.";
        isValid = false;
    }

    if (password === "" || password.length < 8 || !/[@$]/.test(password)) {
        document.getElementById("staffPasswordError").textContent = "Password must be at least 8 characters and contain @ or $.";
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
