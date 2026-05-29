document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('signupForm');
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    togglePassword.addEventListener('click', function () {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent default form submission
        if (validateInputs()) {
            form.submit(); // Submit the form if validation passes
        }
    });

    function validateInputs() {
        let isValid = true;
        const inputs = form.querySelectorAll('input');
        inputs.forEach(input => {
            clearError(input); // Clear previous error messages
            if (input.value.trim() === "") {
                showError(input, `${input.placeholder} is required`);
                isValid = false;
            }
        });
        return isValid;
    }

    function showError(input, message) {
        const errorDisplay = input.nextElementSibling; // Get the next sibling (error message)
        errorDisplay.innerText = message; // Set the error message
        errorDisplay.style.display = 'block'; // Show the error message
    }

    function clearError(input) {
        const errorDisplay = input.nextElementSibling; // Get the next sibling (error message)
        errorDisplay.innerText = ''; // Clear the error message
        errorDisplay.style.display = 'none'; // Hide the error message
    }
});