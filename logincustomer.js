document.addEventListener("DOMContentLoaded", function () {
    const sendOtpButton = document.getElementById("sendOtp");
    const loginForm = document.getElementById("loginForm");

    const CLIENT_ID = "977371043281-o3qhrcmqaj3urdrb3b8pspsf8u4k0h9n.apps.googleusercontent.com";
    const API_KEY = "AIzaSyBoxlNQCs-JH9Fz6nFlMSaH18eCviBsNXY";
    const DISCOVERY_DOCS = ["https://www.googleapis.com/discovery/v1/apis/gmail/v1/rest"];
    const SCOPES = "https://www.googleapis.com/auth/gmail.send";

    let authInstance; // Store Google auth instance

    // Load Gmail API
    function loadGmailAPI() {
        gapi.load("client:auth2", () => {
            gapi.client.init({
                apiKey: API_KEY,
                clientId: CLIENT_ID,
                discoveryDocs: DISCOVERY_DOCS,
                scope: SCOPES,
            }).then(() => {
                authInstance = gapi.auth2.getAuthInstance();
                console.log("Gmail API Loaded Successfully");
            }).catch(error => {
                console.error("Error loading Gmail API:", error);
            });
        });
    }

    // Function to generate a 6-digit OTP
    function generateOTP() {
        return Math.floor(100000 + Math.random() * 900000).toString();
    }

    // Function to validate email format (5 letters + 5 numbers + underscore + name + @banasthali.in)
    function validateEmail(email) {
        const emailPattern = /^[a-z]{5}[0-9]{5}_[a-z]+@banasthali\.in$/;
        return emailPattern.test(email);
    }

    // Function to send OTP email using Gmail API
    function sendEmail(email, otp) {
        if (!authInstance.isSignedIn.get()) {
            alert("Please sign in with Google to send OTP.");
            authInstance.signIn();
            return;
        }

        const emailContent = 
            `To: ${email}\r\n` +
            "Subject: Your OTP Code\r\n" +
            "Content-Type: text/plain; charset=UTF-8\r\n\r\n" +
            `Your OTP is: ${otp}\n\nPlease do not share this code with anyone.`;

        const base64EncodedEmail = btoa(emailContent).replace(/\+/g, '-').replace(/\//g, '_');

        gapi.client.gmail.users.messages.send({
            'userId': 'me',
            'resource': {
                'raw': base64EncodedEmail
            }
        }).then(() => {
            alert("OTP sent successfully! Check your email.");
        }).catch(error => {
            alert("Failed to send OTP. Please try again.");
            console.error("Gmail API Error:", error);
        });
    }

    // Handle "Send OTP" button click
    sendOtpButton.addEventListener("click", function () {
        const email = document.getElementById("email").value;

        if (!validateEmail(email)) {
            alert("Invalid email format! Example: abbca22220_teena@banasthali.in");
            return;
        }

        // Generate OTP and store in sessionStorage
        const otp = generateOTP();
        sessionStorage.setItem("otp", otp);

        // Send OTP via Gmail API
        sendEmail(email, otp);
    });

    // Handle login form submission
    loginForm.addEventListener("submit", function (event) {
        event.preventDefault(); // Prevent actual form submission

        const enteredOtp = document.getElementById("otp").value;
        const storedOtp = sessionStorage.getItem("otp");
        const password = document.getElementById("password").value;

        if (!storedOtp || enteredOtp !== storedOtp) {
            alert("Invalid OTP! Please try again.");
            return;
        }

        if (password.length < 6) {
            alert("Password must be at least 6 characters long.");
            return;
        }

        alert("Login successful! Redirecting...");
        window.location.href = "homepage2.html"; // Redirect on successful login
    });

    // Load Gmail API on page load
    loadGmailAPI();
});
