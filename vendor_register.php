<?php
session_start();
include 'db.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $restaurant_name = $_POST['restaurant_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

     $email = trim($_POST["email"]); // Remove extra spaces
$email = strtolower($email); // Convert to lowercase

// Check if email ends with @banasthali.in
if (substr($email, -14) !== "@banasthali.in") {
    die("❌ Only Banasthali email IDs are allowed.");
}


    // Use crypt() to hash the password
    $hashed_password = crypt($password, base64_encode($password));

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO vendors (name, restaurant_name, email, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $restaurant_name, $email, $hashed_password);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Registration successful!";
        header("Location: vendor_login.html"); // Redirect to login page
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>