document.getElementById("profileForm").addEventListener("submit", function(event) {
    let isValid = true;

    
    document.getElementById("profile_fullnameError").textContent = "";
    document.getElementById("profile_emailError").textContent = "";
    document.getElementById("profile_phonenumberError").textContent = "";
    document.getElementById("profile_addressError").textContent = "";

    
    let fullname = document.getElementById("full name").value.trim();
    if (fullname === "") {
        document.getElementById("profile_fullnameError").textContent = "Name is required.";
        isValid = false;
    }

    
    let email = document.getElementById("email").value.trim();
    if (email === "" || !email.includes("@") || !email.includes(".")) {
        document.getElementById("profile_emailError").textContent = "Please enter a valid email address.";
        isValid = false;
    }

    
    let phonenumber = document.getElementById("phone number").value.trim();
    if (!/^01[0-9]{9}$/.test(phonenumber)) {
        document.getElementById("profile_phonenumberError").textContent = "Please enter a valid 11-digit Bangladesh phone number.";
        isValid = false;
    }

    
    let address = document.getElementById("address").value.trim();
    if (address === "") {
        document.getElementById("profile_addressError").textContent = "Address is required.";
        isValid = false;
    }

    
    if (!isValid) {
        event.preventDefault();
    }
});

document.getElementById("profileForm").addEventListener("reset", function() {
    setTimeout(function() {
        document.getElementById("profile_fullnameError").textContent = "";
        document.getElementById("profile_emailError").textContent = "";
        document.getElementById("profile_phonenumberError").textContent = "";
        document.getElementById("profile_addressError").textContent = "";
    }, 0);
});
