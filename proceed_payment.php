<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT c.id AS cart_id, f.id AS food_item_id, f.name AS food_item_name, f.price, c.quantity, v.restaurant_name, f.vendor_id 
          FROM cart c 
          JOIN food_items f ON c.food_item_id = f.id 
          JOIN vendors v ON f.vendor_id = v.id 
          WHERE c.user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<div class='alert alert-info'>Your order is empty.</div>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 20px;
        }

        header {
            background-color: black;
            color: white;
            padding: 10px 0;
            text-align: center;
        }

        header a {
            color: white;
            text-decoration: none;
            font-size: 24px;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }

        .summary {
            margin-top: 30px;
            border-top: 2px solid #eee;
            padding-top: 20px;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
        }

        .total-amount {
            font-weight: bold;
            font-size: 18px;
            color: green;
        }

        .alert-info {
            background-color: #d1ecf1;
            padding: 15px;
            border-radius: 5px;
            color: #0c5460;
            margin: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
<header>
    <a href="homepage_after.php">YummyYatra</a>
</header>

<div class="container">
    <h2>Your Order Summary</h2>

    <form action="process_order.php" method="POST">
        <table>
            <tr>
                <th>Food Item</th>
                <th>Restaurant</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
            </tr>

            <?php
            $subtotal = 0;
            $order_items = array(); // Use array() instead of []

            while ($row = $result->fetch_assoc()) {
                $item_total = $row['price'] * $row['quantity'];
                $subtotal += $item_total;

                // Store order items for later insertion into view_order table
                $order_items[] = array(
                    'food_item_id' => $row['food_item_id'],
                    'quantity' => $row['quantity'],
                    'vendor_id' => $row['vendor_id']
                );

                echo "<tr>
                        <td>" . htmlspecialchars($row['food_item_name']) . "</td>
                        <td>" . htmlspecialchars($row['restaurant_name']) . "</td>
                        <td>₹" . htmlspecialchars($row['price']) . "</td>
                        <td>" . htmlspecialchars($row['quantity']) . "</td>
                        <td>₹" . htmlspecialchars($item_total) . "</td>
                      </tr>";
            }

            $delivery_charge = 20;
            $packing_charge = 10;
            $total_to_pay = $subtotal + $delivery_charge + $packing_charge;
            ?>

        </table>

        <div class="summary">
            <div class="summary-item">
                <span>Subtotal</span>
                <span>₹<?php echo number_format($subtotal, 2); ?></span>
            </div>
            <div class="summary-item">
                <span>Delivery Charges</span>
                <span>₹<?php echo number_format($delivery_charge, 2); ?></span>
            </div>
            <div class="summary-item">
                <span>Packing Charges</span>
                <span>₹<?php echo number_format($packing_charge, 2); ?></span>
            </div>
            <div class="summary-item total-amount">
                <span>Total Amount to Pay</span>
                <span>₹<?php echo number_format($total_to_pay, 2); ?></span>
            </div>
        </div>

        <!-- Hidden fields to send order data -->
        <input type="hidden" name="user_id" value="<?php echo $_SESSION['user_id']; ?>">
        <input type="hidden" name="delivery_charge" value="<?php echo $delivery_charge; ?>">
        <input type="hidden" name="packing_charge" value="<?php echo $packing_charge; ?>">

        <?php foreach ($order_items as $index => $item): ?>
            <input type="hidden" name="items[<?php echo $index; ?>][food_item_id]" value="<?php echo $item['food_item_id']; ?>">
            <input type="hidden" name="items[<?php echo $index; ?>][quantity]" value="<?php echo $item['quantity']; ?>">
            <input type="hidden" name="items[<?php echo $index; ?>][vendor_id]" value="<?php echo $item['vendor_id']; ?>">
        <?php endforeach; ?>

        <div style="text-align: center; margin-top: 30px;">
            <button type="submit" style="padding: 10px 30px; font-size: 16px; background-color: black; color: white; border: none; border-radius: 5px; cursor: pointer;">
                Place Order
            </button>
            <p style="margin-top: 10px; font-style: italic; color: gray;">Payment to be made at the time of delivery.</p>
        </div>
    </form>
</div>

</body>
</html>