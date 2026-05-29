<?php
session_start();
include 'db.php'; // Include the database connection

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $firstname = trim($_POST['firstname']);
    $lastname = trim($_POST['lastname']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);
    $address = trim($_POST['address']);

$email = strtolower($email); // Convert to lowercase

// Check if email ends with @banasthali.in
if (substr($email, -14) !== "@banasthali.in") {
    echo "<script>
            alert('❌ Only Banasthali email IDs are allowed.');
            window.location.href = 'sign_up.html';
          </script>";
    die();
}

    // Validate inputs
    if (empty($firstname) || empty($lastname) || empty($email) || empty($password) || empty($confirm_password) || empty($address)) {
        echo "All fields are required.";
        exit;
    }

    // Check if the email already exists
    $check_query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // User already exists
		   echo "<script>
            alert('You are already registered.');
            window.location.href = 'login.php';
          </script>";
        exit(); // Stop script execution
    }
    $stmt->close();

    // Validate password confirmation
    if ($password !== $confirm_password) {
	    echo "<script>
            alert('Passwords do not match.');
            window.location.href = 'sign_up.html';
          </script>";
        exit();
    }

 // Use crypt() to hash the password
    $hashed_password = crypt($password, base64_encode($password));

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO users (firstname, lastname, email, password, address) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $firstname, $lastname, $email, $hashed_password, $address);

    // Execute the statement
    if ($stmt->execute()) {
        // Registration successful, redirect to homepage
        header("Location: login.php"); // Redirect to homepage after successful registration
        exit(); // Stop script execution
    } else {
        echo "Error: " . $stmt->error; // Display the error message
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>