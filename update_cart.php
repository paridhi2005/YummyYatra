<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo 'User  not logged in';
    exit();
}

// Get the cart ID and new quantity from the POST request
$cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : null;
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : null;

// Validate input
if ($cart_id === null || $quantity === null || $quantity < 1) {
    echo 'Invalid cart ID or quantity';
    exit();
}

// Update the quantity in the database
$update_query = "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($update_query);
$stmt->bind_param("iii", $quantity, $cart_id, $_SESSION['user_id']);

if ($stmt->execute()) {
    echo 'Quantity updated successfully';
} else {
    echo 'Error updating quantity: ' . $stmt->error;
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>