<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Fetch cart items for the user, including restaurant names
$query = "SELECT c.id AS cart_id, f.name AS food_item_name, f.price, c.quantity, v.restaurant_name 
          FROM cart c 
          JOIN food_items f ON c.food_item_id = f.id 
          JOIN vendors v ON f.vendor_id = v.id 
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<div class='alert alert-info'>Your cart is empty.</div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart</title>
    <link rel="stylesheet" href="cart.css"> <!-- Link to your CSS file -->
    <style>
        /* Add your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 50px,50px,0px,80px;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th, td {
            padding: 10px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        .remove-button {
            color: #dc3545; /* Red color */
            text-decoration: none;
        }

        .remove-button:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 5px;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }

        .alert-info {
            color: #0c5460;
            background-color: #d1ecf1;
            border-color: #bee5eb;
        }

        .quantity-button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
        }

        .quantity-button:hover {
            background-color: #0056b3;
        }

        .quantity-input {
            width: 50px;
            text-align: center;
        }
         h1 {
            background-color:black;
            color: white;
            height:60px;
       }
        header {
            background:black;
            color: #fff;
            width:100%;
            padding: 10px 0;
            text-align: center;
            position: relative; /* Added for positioning the nav */
        }
        a:hover{
        color:yellow;
        }
        .checkout-button:hover{
            color:blue;
        }
    </style>
</head>
<body><header>
        <div><h1><a href="homepage_after.php">YummyYatra</a></h1></div>
    </header>
    <div class="container">
        <h2>Your Cart</h2>
        <table>
            <tr>
                <th>Food Item</th>
                <th>Restaurant</th> <!-- New column for restaurant name -->
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            <?php
            $total_price = 0;
            while ($row = $result->fetch_assoc()) {
                $item_total = $row['price'] * $row['quantity'];
                $total_price += $item_total;
                echo "<tr>
                        <td>" . htmlspecialchars($row['food_item_name']) . "</td>
                        <td>" . htmlspecialchars($row['restaurant_name']) . "</td> <!-- Display restaurant name -->
                        <td>₹" . htmlspecialchars($row['price']) . "</td>
                        <td>
                            <form action='update_quantity.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='cart_id' value='" . htmlspecialchars($row['cart_id']) . "'>
                                <button type='submit' name='action' value='decrease' class='quantity-button'>-</button>
                                <input type='text' name='quantity' value='" . htmlspecialchars($row['quantity']) . "' class='quantity-input' readonly>
                                <button type='submit' name='action' value='increase' class='quantity-button'>+</button>
                            </form>
                        </td>
                        <td>₹" . htmlspecialchars($item_total) . "</td>
                        <td>
                            <form action='remove_from_cart.php' method='POST' style='display:inline;'>
                                <input type='hidden' name='food_item_id' value='" . htmlspecialchars($row['cart_id']) . "'>
                                <button type='submit' class='remove-button' onclick='return confirm(\"Are you sure you want to remove this item from your cart?\");'>Remove</button>
                            </form>
                        </td>
                      </tr>";
            }
            ?>
        </table>
        <div class="total-price">Total Price: ₹<?php echo htmlspecialchars($total_price); ?></div>
        <a href="proceed_payment.php" class="checkout-button">Proceed to Checkout</a>
    </div>

    <script>
        // Display alert messages if they exist
        <?php if ($message): ?>
            alert("<?php echo $message; ?>");
        <?php endif; ?>

        <?php if ($error): ?>
            alert("<?php echo $error; ?>");
        <?php endif; ?>
    </script>
</body>
</html>