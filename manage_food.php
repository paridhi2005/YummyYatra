<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Food Items - YummYatra</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }
        h1 {
            background-color:black;
            color:#fb8c00; ;
            height:40px;
       }
       a:hover{
       color:yellow;
       }
       header {
            background:#ff5722;
            color: #fb8c00; 
            padding: 10px 0;
            text-align: center;
            position: relative; /* Added for positioning the nav */
        }
        h2 {
            text-align: center;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color:#ff5722;;
            color: white;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
        img {
            max-width: 100px;
            height: auto;
        }
        .actions a {
            margin-right: 10px;
            text-decoration: none;
            color: #007bff;
        }
        .actions a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
<header>
        <div><h1><a href="vendor_dashboard.php">YummyYatra</a></h1></div>
</header>
    <h2>Existing Food Items</h2>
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
            session_start();
            include 'db.php'; // Include your database connection

            // Check if vendor_id is set in the session
            if (!isset($_SESSION['vendor_id'])) {
                die("You must be logged in to manage food items.");
            }

            $vendor_id = $_SESSION['vendor_id']; // Get vendor ID from session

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
                            <a href='edit_food_item.php?id=" . htmlspecialchars($row['id']) . "'>Edit</a> |
                            <a href='delete_food_item.php?id=" . htmlspecialchars($row['id']) . "' onclick='return confirm(\"Are you sure you want to delete this item?\");'>Delete</a>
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
</body>
</html>