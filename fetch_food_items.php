
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'db.php'; // Include the database connection
$query = "SELECT * FROM food_items";
$result = $conn->query($query);

$food_items = array();
while ($row = $result->fetch_assoc()) {
    $food_items[] = $row;
}

// Return JSON response
header('Content-Type: application/json'); // Set the content type to JSON
echo json_encode($food_items);

$conn->close(); // Close the connection
?>