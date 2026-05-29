<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Food Items - YummYatra</title>
    <link rel="stylesheet" href="styles.css">
	<link rel="stylesheet" href="common_menu.css"><!-- css -->
    
</head>
<body>
	<div class="announcement-bar">
            <div id="announcement-text">
                
            </div>
        </div>
    
        <!-- Main content of your website goes here -->

        <script src="homepage.js"></script>
        <!-- Header with search and sell button -->
        <div class="header">
                <a href="#" class="toHome logo">
                    <h2 style="font-family:cursive;">YUMMY YATRA</h2>
                </a>
				
				<!--
                <div class="find-bar">
                    <input type="text" placeholder="Find Pizza, Burger and many more...">
                    <button class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></button>
                </div>
				-->
        

            <div class="auth-buttons">
                <a href="vendorsHome.html" class="sell-btn">JOIN US</a>
                <a href="sign_up.html" class="login">Sign Up</a>
                <!-- <a href="sign_in.html" class="logout">Logout</a> -->
            </div>
        </div>
    <h2>Annapurna – Serving Blessings on Every Plate!</h2>
    <table>
        <thead>
            <tr>
                <th>No</th> <!-- New column for item number -->
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Category</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php
            //session_start();
            include 'db.php'; // Include your database connection

            // Check if vendor_id is set in the session
            //if (!isset($_SESSION['vendor_id'])) {
              //  die("You must be logged in to manage food items.");
            //}
			$vendor_id = 8; 
            //$vendor_id = $_SESSION['vendor_id']; // Get vendor ID from session

            // Fetch existing food items from the database for the logged-in vendor
            $query = "SELECT * FROM food_items WHERE vendor_id = ?"; // Adjust table name as necessary
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $vendor_id);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $item_number = 1; // Initialize item number
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $item_number++ . "</td>"; // Display item number
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['description']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['price']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['category']) . "</td>"; // Added category column
                    echo "<td><img src='" . htmlspecialchars($row['image']) . "' alt='" . htmlspecialchars($row['name']) . "'></td>";
                    echo "<td class='actions'>
        <form action='add_to_cart.php' method='POST' style='margin: 0;'>
            <input type='hidden' name='food_id' value='" . htmlspecialchars($row['id']) . "'>
            <button type='submit' style='background-color:#FF7F11; color:white; border:none; padding:8px 12px; border-radius:5px; cursor:pointer;'>Add to Cart</button>
        </form>
      </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No food items found.</td></tr>";
            }

            // Close the statement and database connection
            $stmt->close();
            $conn->close();
            ?>
        </tbody>
    </table>
	<script src="common.js"></script>
</body>
</html>