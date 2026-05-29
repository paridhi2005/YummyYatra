<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Get the cart item ID and action from the POST request
$cart_id = isset($_POST['cart_id']) ? $_POST['cart_id'] : null;
$action = isset($_POST['action']) ? $_POST['action'] : null;

// Validate the cart item ID and action
if ($cart_id === null || $action === null) {
    $_SESSION['error'] = 'Invalid request.';
    header("Location: cart.php");
    exit();
}

// Prepare to get the current quantity
$query = "SELECT quantity FROM cart WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $cart_id, $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $_SESSION['error'] = 'Item not found in cart.';
    header("Location: cart.php");
    exit();
}

$row = $result->fetch_assoc();
$current_quantity = $row['quantity'];

// Determine the new quantity based on the action
if ($action === 'increase') {
    $new_quantity = $current_quantity + 1;
} elseif ($action === 'decrease') {
    $new_quantity = max(1, $current_quantity - 1); // Prevent quantity from going below 1
} else {
    $_SESSION['error'] = 'Invalid action.';
    header("Location: cart.php");
    exit();
}

// Prepare and execute the update query
$update_query = "UPDATE cart SET quantity = ? WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($update_query);
$stmt->bind_param("iii", $new_quantity, $cart_id, $_SESSION['user_id']);

if ($stmt->execute()) {
    $_SESSION['message'] = 'Quantity updated successfully.';
} else {
    $_SESSION['error'] = 'Error updating quantity: ' . $stmt->error;
}

// Redirect back to cart.php
header("Location: cart.php");
$stmt->close();
$conn->close();
?>