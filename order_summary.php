<?php
session_start();
include 'db.php';

// Check if the vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.php");
    exit();
}

// Get the vendor ID from the session
$vendor_id = $_SESSION['vendor_id'];

// Query to fetch total summary of orders by date
$summary_query = "SELECT DATE(o.created_at) AS order_date, 
                         SUM(o.quantity * f.price) AS total_amount
                  FROM view_order o 
                  JOIN food_items f ON o.food_item_id = f.id 
                  WHERE f.vendor_id = ? 
                  GROUP BY DATE(o.created_at) 
                  ORDER BY DATE(o.created_at) DESC";

$summary_stmt = $conn->prepare($summary_query);
$summary_stmt->bind_param("i", $vendor_id);
$summary_stmt->execute();
$summary_result = $summary_stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Summary</title>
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
            margin-bottom: 30px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<header>
    <a href="vendor_dashboard.php">YummyYatra - Vendor Dashboard</a>
</header>

<div class="container">
    <h2>Total Summary of Orders by Date</h2>

    <?php if ($summary_result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Date</th>
                <th>Total Amount</th>
            </tr>
            <?php while ($summary_row = $summary_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($summary_row['order_date']); ?></td>
                    <td>₹<?php echo number_format($summary_row['total_amount'], 2); ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p>No orders found for your restaurant.</p>
    <?php endif; ?>
</div>

</body>
</html>