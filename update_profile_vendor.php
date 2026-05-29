<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.php");
    exit();
}

// Get vendor ID from session
$vendor_id = $_SESSION['vendor_id'];

// Get form data
$name = $_POST['name'];
$restaurant_name = $_POST['restaurant_name'];
$email = $_POST['email'];

// Handle logo upload
$logo = null;
if (isset($_FILES['logo']) && $_FILES['logo']['error'] == UPLOAD_ERR_OK) {
    $target_dir = "uploads/"; // Directory to save uploaded logos
    $target_file = $target_dir . basename($_FILES["logo"]["name"]);
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // Check if the file is an image
    $check = getimagesize($_FILES["logo"]["tmp_name"]);
    if ($check !== false) {
        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["logo"]["tmp_name"], $target_file)) {
            $logo = $target_file; // Save the logo path
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    } else {
        echo "File is not an image.";
    }
}

// Prepare and execute the update query
$update_query = "UPDATE vendors SET name = ?, restaurant_name = ?, email = ?" . ($logo ? ", logo = ?" : "") . " WHERE id = ?";
$stmt = $conn->prepare($update_query);
if ($logo) {
    $stmt->bind_param("ssssi", $name, $restaurant_name, $email, $logo, $vendor_id);
} else {
    $stmt->bind_param("sssi", $name, $restaurant_name, $email, $vendor_id);
}

if ($stmt->execute()) {
    // Redirect to profile page after successful update
    header("Location: vendor_profile.php");
    exit();
} else {
    echo "Error updating profile: " . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>