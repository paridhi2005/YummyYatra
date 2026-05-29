<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the user ID and charges from the POST request
    $user_id = $_POST['user_id'];
    $delivery_charge = $_POST['delivery_charge'];
    $packing_charge = $_POST['packing_charge'];

    // Prepare the insert query for view_order
    $insert_query = "INSERT INTO view_order (user_id, food_item_id, quantity, vendor_id) VALUES (?, ?, ?, ?)";
    $insert_stmt = $conn->prepare($insert_query);

    // Loop through the items and insert them into the view_order table
    foreach ($_POST['items'] as $item) {
        // Accessing the item properties using the correct syntax
        $food_item_id = $item['food_item_id'];
        $quantity = $item['quantity'];
        $vendor_id = $item['vendor_id'];

        // Bind parameters and execute the insert
        $insert_stmt->bind_param("iiii", $user_id, $food_item_id, $quantity, $vendor_id);
        $insert_stmt->execute();
    }

    // Clear the cart
    $delete_query = "DELETE FROM cart WHERE user_id = ?";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->bind_param("i", $user_id);
    $delete_stmt->execute();

    // Close statements
    $insert_stmt->close();
    $delete_stmt->close();

    // Show an alert message and redirect to the homepage
    echo "<script>alert('Order Confirmed!'); window.location.href = 'homepage_after.php';</script>";
    exit();
} else {
    echo "<script>alert('Invalid request.'); window.location.href = 'homepage_after.php';</script>";
    exit();
}
?>