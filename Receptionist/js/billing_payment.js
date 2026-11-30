document.getElementById("receptionistForm").addEventListener("submit", function(event) {
    let isValid = true;

    
    document.getElementById("pay_billing_idError").textContent = "";
    document.getElementById("payment_methodError").textContent = "";
    document.getElementById("amount_tenderedError").textContent = "";

 
    let billingId = document.getElementById("pay_billing_id").value.trim();
    let paymentMethod = document.getElementById("payment_method").value;
    let amount = document.getElementById("amount_tendered").value;

    if (billingId === "") {
        document.getElementById("pay_billing_idError").textContent = "Billing Reference ID is required.";
        isValid = false;
    }

    if (paymentMethod === "") {
        document.getElementById("payment_methodError").textContent = "Please select a payment method.";
        isValid = false;
    }

    if (amount === "" || !Number.isFinite(Number(amount)) || Number(amount) <= 0) {
        document.getElementById("amount_tenderedError").textContent = "Amount must be greater than 0.";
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
