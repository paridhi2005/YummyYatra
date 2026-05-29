<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Get the cart item ID from the POST request
$cart_id = isset($_POST['food_item_id']) ? $_POST['food_item_id'] : null;

// Validate the cart item ID
if ($cart_id === null) {
    $_SESSION['error'] = 'Invalid cart item ID.';
    header("Location: cart.php");
    exit();
}

// Debugging: Log the user ID and cart item ID
error_log("User  ID: " . $_SESSION['user_id']);
error_log("Cart Item ID: " . $cart_id);

// Prepare and execute the delete query
$delete_query = "DELETE FROM cart WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($delete_query);
$stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);

if ($stmt->execute()) {
    // Check if any rows were affected
    if ($stmt->affected_rows > 0) {
        $_SESSION['message'] = 'Item removed from cart successfully.';
    } else {
        $_SESSION['error'] = 'No item found to remove.';
    }
    header("Location: cart.php");
} else {
    // Redirect back to cart.php with an error message
    $_SESSION['error'] = 'Error removing item from cart: ' . $stmt->error;
    header("Location: cart.php");
}

// Close the statement and connection
$stmt->close();
$conn->close();
?>