<?php
session_start();
include 'db.php'; // Include the database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

      $email = trim($_POST["email"]); // Remove extra spaces
$email = strtolower($email); // Convert to lowercase

// Check if email ends with @banasthali.in
if (substr($email, -14) !== "@banasthali.in") {
    die("❌ Only Banasthali email IDs are allowed.");
}

    // Prepare and bind
    $stmt = $conn->prepare("SELECT * FROM vendors WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if vendor exists
    if ($result->num_rows > 0) {
        $vendor = $result->fetch_assoc();
        // Verify the password using crypt()
        if (crypt($password, $vendor['password']) === $vendor['password']) {
            $_SESSION['vendor_id'] = $vendor['id']; // Store vendor ID in session
            header("Location: vendor_dashboard.php"); // Redirect to vendor dashboard
        } else {
            echo "Invalid password.";
        }
    } else {
        echo "No vendor found with that email.";
    }

    // Close the statement and connection
    $stmt->close();
}
?>