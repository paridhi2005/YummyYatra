// vendor_script.js

// Function to validate email format
function validateEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(String(email).toLowerCase());
}

// Function to validate vendor registration form
function validateVendorRegistrationForm() {
    const name = document.getElementById('name').value;
    const restaurantName = document.getElementById('restaurant_name').value;
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    if (name.trim() === "") {
        alert("Please enter your name.");
        return false;
    }

    if (restaurantName.trim() === "") {
        alert("Please enter your restaurant name.");
        return false;
    }

    if (!validateEmail(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    return true; // Form is valid
}

// Function to validate vendor login form
function validateVendorLoginForm() {
    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;

    if (!validateEmail(email)) {
        alert("Please enter a valid email address.");
        return false;
    }

    if (password.length < 6) {
        alert("Password must be at least 6 characters long.");
        return false;
    }

    return true; // Form is valid
}

// Attach validation to forms
document.getElementById('vendorRegisterForm').onsubmit = function () {
    return validateVendorRegistrationForm();
};

document.getElementById('vendorLoginForm').onsubmit = function () {
    return validateVendorLoginForm();
};