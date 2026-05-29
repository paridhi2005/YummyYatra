<?php
session_start();
include 'db.php'; // Include the database connection

// Check if vendor_id is set in the session
if (!isset($_SESSION['vendor_id'])) {
    die("You must be logged in to add food items.");
}

$vendor_id = $_SESSION['vendor_id']; // Get vendor ID from session
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category']; // Get the category from the form

    // Handle file upload
    $target_dir = "uploads/";
    
    // Check if the uploads directory exists, if not create it
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true); // Create the directory with appropriate permissions
    }

    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    
    // Move the uploaded file
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        // Prepare and bind
        $stmt = $conn->prepare("INSERT INTO food_items (vendor_id, name, description, price, category, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssss", $vendor_id, $name, $description, $price, $category, $target_file);

        // Execute the statement
        if ($stmt->execute()) {
            echo "Food item added successfully!";
            header("Location: vendor_dashboard.php"); // Redirect to dashboard
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
    } else {
        echo "Error uploading file.";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>