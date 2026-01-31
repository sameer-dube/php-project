document.addEventListener("DOMContentLoaded", function () {
    const vehicleSelect = document.getElementById("vehicle");
    const durationInput = document.getElementById("duration");
    const amountInput = document.getElementById("amount");

    const vehicleRates = {
        "Car": 50,    // Price per day in USD
        "Bike": 20,
        "SUV": 80,
        "Van": 60
    };

    // Update the amount based on selected vehicle and duration
    function updateAmount() {
        const vehicle = vehicleSelect.value;
        const duration = parseInt(durationInput.value) || 1;
        const rate = vehicleRates[vehicle];
        amountInput.value = rate * duration;
    }

    vehicleSelect.addEventListener("change", updateAmount);
    durationInput.addEventListener("input", updateAmount);

    // Initialize amount when page loads
    updateAmount();

    // Handle form submission (simulate payment)
    const form = document.getElementById("booking-form");
    form.addEventListener("submit", function (e) {
        e.preventDefault();

        const name = document.getElementById("name").value;
        const vehicle = vehicleSelect.value;
        const duration = document.getElementById("duration").value;
        const totalAmount = amountInput.value;

        alert(`Thank you, ${name}! Your booking for a ${vehicle} for ${duration} days has been successfully processed. Total: $${totalAmount}`);
    });
});
