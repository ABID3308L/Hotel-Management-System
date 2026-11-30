// ===== Login Form Validation =====
const loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", function (event) {
        let messages = [];

        const role = document.getElementById("role").value.trim();
        const username = document.getElementById("username").value.trim();
        const password = document.getElementById("password").value;
        const error = document.getElementById("error");

        error.textContent = "";
        error.style.display = "none";

        if (role === "") messages.push("Please select your role.");
        if (username === "") messages.push("Username or email is required.");
        if (password.trim() === "") {
            messages.push("Password is required.");
        } else {
            if (password.length < 8) {
                messages.push("Password must be at least 8 characters.");
            }
            if (!/[0-9]/.test(password)) {
                messages.push("Password must contain at least one number.");
            }
            if (!/[@$#]/.test(password)) {
                messages.push("Password must contain at least one of @, $ or #.");
            }
        }

        event.preventDefault();

        if (messages.length > 0) {
            error.textContent = messages.join(" ");
            error.style.display = "block";
        } else {
            const rolePages = {
                admin: "../admin/index.html",
                guest: "../guest/index.html",
                receptionist: "../Receptionist/index.html",
                housekeeping: "../housekeeping/index.html"
            };

            window.location.href = rolePages[role];
        }
    });
}

// ===== Guest Sign Up Form Validation =====
const signupForm = document.getElementById("signupForm");

if (signupForm) {
    signupForm.addEventListener("submit", function (event) {
        let isValid = true;

        const name = document.getElementById("fullName").value.trim();
        const email = document.getElementById("email").value.trim();
        const username = document.getElementById("username").value.trim();
        const phone = document.getElementById("phone").value.trim();
        const password = document.getElementById("password").value;
        const confirmPassword = document.getElementById("confirmPassword").value;
        const terms = document.getElementById("terms").checked;

        const fields = [
            "nameError", "emailError", "usernameError", "phoneError",
            "passwordError", "confirmPasswordError", "termsError"
        ];
        fields.forEach(function (id) {
            document.getElementById(id).textContent = "";
        });

        if (name === "") {
            document.getElementById("nameError").textContent = "Full name is required.";
            isValid = false;
        }

        if (email === "" || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            document.getElementById("emailError").textContent = "Please enter a valid email address.";
            isValid = false;
        }

        if (username === "") {
            document.getElementById("usernameError").textContent = "Username is required.";
            isValid = false;
        }

        if (!/^01[3-9]\d{8}$/.test(phone)) {
            document.getElementById("phoneError").textContent = "Enter a valid 11-digit Bangladesh phone number.";
            isValid = false;
        }

        if (password.trim() === "") {
            document.getElementById("passwordError").textContent = "Password is required.";
            isValid = false;
        } else if (password.length < 8) {
            document.getElementById("passwordError").textContent = "Password must be at least 8 characters.";
            isValid = false;
        } else if (!/[0-9]/.test(password)) {
            document.getElementById("passwordError").textContent = "Password must contain at least one number.";
            isValid = false;
        } else if (!/[@$#]/.test(password)) {
            document.getElementById("passwordError").textContent = "Password must contain at least one of @, $ or #.";
            isValid = false;
        }

        if (confirmPassword === "") {
            document.getElementById("confirmPasswordError").textContent = "Please confirm your password.";
            isValid = false;
        } else if (password !== confirmPassword) {
            document.getElementById("confirmPasswordError").textContent = "Passwords do not match.";
            isValid = false;
        }

        if (!terms) {
            document.getElementById("termsError").textContent = "You must agree to the terms and conditions.";
            isValid = false;
        }

        event.preventDefault();

        if (isValid) {
            const guestAccount = {
                fullName: name,
                email: email,
                username: username,
                phone: phone,
                password: password,
                role: "guest"
            };

            localStorage.setItem("hotelRelexGuestAccount", JSON.stringify(guestAccount));
            alert("Sign up completed successfully. Please log in.");
            window.location.href = "index.html";
        }
    });

    signupForm.addEventListener("reset", function () {
        document.querySelectorAll(".field-error").forEach(function (item) {
            item.textContent = "";
        });
        const error = document.getElementById("error");
        if (error) error.textContent = "";
    });
}
