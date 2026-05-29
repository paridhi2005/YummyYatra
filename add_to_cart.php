<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
        echo "<script>
            alert('User  not logged in.');
            window.location.href = 'login.php';
          </script>";
    exit();
}

// Get food item ID and quantity from POST request
$food_item_id = isset($_POST['food_id']) ? $_POST['food_id'] : null; // Ensure the key matches the AJAX request
$quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1; // Default to 1 if not set

// Validate input
if ($food_item_id === null || $quantity <= 0) {
    echo 'Invalid food item ID or quantity';
    exit();
}

// Check if the item already exists in the cart
$query = "SELECT * FROM cart WHERE user_id = ? AND food_item_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $_SESSION['user_id'], $food_item_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Item already exists, update the quantity
    $cart_item = $result->fetch_assoc();
    $new_quantity = $cart_item['quantity'] + $quantity;
    $update_query = "UPDATE cart SET quantity = ? WHERE id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("ii", $new_quantity, $cart_item['id']);
    
    if ($update_stmt->execute()) {
        echo 'Item quantity updated in cart';
    } else {
        echo 'Error updating item quantity: ' . $update_stmt->error;
    }
} else {
    // Item does not exist, insert a new record
    $insert_query = "INSERT INTO cart (user_id, food_item_id, quantity) VALUES (?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bind_param("iii", $_SESSION['user_id'], $food_item_id, $quantity);
    
    if ($insert_stmt->execute()) {
        echo 'Item added to cart';
    } else {
        echo 'Error adding item to cart: ' . $insert_stmt->error;
    }
}

// Close statements and connection
$stmt->close();
$conn->close();
?>