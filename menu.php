<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect to login if not logged in
    exit();
}

// Get the restaurant name from the URL parameter
$restaurant_name = isset($_GET['restaurant']) ? $_GET['restaurant'] : null;

// Validate the restaurant name
if ($restaurant_name === null) {
    echo "Invalid restaurant.";
    exit();
}

// Fetch the vendor ID based on the restaurant name
$query = "SELECT id FROM vendors WHERE restaurant_name = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("s", $restaurant_name);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "Restaurant not found.";
    exit();
}

$vendor = $result->fetch_assoc();
$vendor_id = $vendor['id'];

// Fetch food items for the selected restaurant
$food_query = "SELECT * FROM food_items WHERE vendor_id = ?";
$food_stmt = $conn->prepare($food_query);
$food_stmt->bind_param("i", $vendor_id);
$food_stmt->execute();
$food_result = $food_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($restaurant_name); ?> Menu</title>
    <link rel="stylesheet" href="menu.css"> <!-- Link to your CSS file -->
	
    <style>
        /* Add your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #ff7f11; /* Black header */
            color: Black;
            padding: 10px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
			height: 5rem;	
			
        }

        .header .logo {
            font-size: 1.8rem;
            font-family: 'Pacifico', cursive;
            color: #000000; /* Pastel yellow accent */
            text-decoration: none;
			align-items: center;
			margin-bottom:10px;
        }
		 .header .logo:hover{
		 	color:#FFFF00;
		 }
        .auth-buttons {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 0;
			margin-bottom:10px;
            flex-wrap: wrap;
        }

        .auth-buttons a {
            color: black;
            text-decoration: none;
            padding: 8px 14px;
            border-radius: 6px;
            transition: all 0.3s ease;
            background-color: transparent;
            border: 1px solid #ffe70f;
            font-weight: 500;
        }

        .auth-buttons a:hover {
            background-color: #ffe70f;
            color: black;
        }

        .search-form {
            text-align: center;
            margin: 10px 0;
        }

        .search-form input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .search-form button {
            padding: 10px 15px;
            background-color: #000000;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 5px;
        }

        .search-form button:hover {
            background-color: #e5533d;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
        }

        .results-list {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }

        .food-item {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            text-align: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            transition: transform 0.2s;
        }

        .food-item:hover {
            transform: scale(1.05);
        }

        .food-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }

        .add-to-cart {
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .add-to-cart:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
	
    <div class="header">
        <a href="homepage_after.php" class="toHome logo">
            <h2 style="font-family:cursive;">YUMMY YATRA</h2>
        </a>
        <div class="auth-buttons">
            <span class="user-greeting">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
            <a href="cart.php" class="cart-btn"><i class="fa-solid fa-shopping-cart"></i> Cart</a>
            <a href="profile.php" class="profile-btn"><i class="fa-solid fa-user"></i> Profile</a>
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </div>

    <div class="search-results">
        <div class="search-form">
            <form action="search_result.php" method="GET">
                <input type="text" name="query" placeholder="Search for food items...">
                <button type="submit">Search</button>
            </form>
        </div>
        <h2><?php echo htmlspecialchars($restaurant_name); ?> Menu</h2>
        <div class="results-list">
            <?php
            if ($food_result->num_rows > 0) {
                while ($food_item = $food_result->fetch_assoc()) {
                    $food_name = htmlspecialchars($food_item['name']);
                    $food_description = htmlspecialchars($food_item['description']);
                    $food_price = htmlspecialchars($food_item['price']);
                    $food_image = htmlspecialchars($food_item['image']);
                    $food_id = htmlspecialchars($food_item['id']); // Assuming there's an ID for each food item

                    echo "<div class='food-item'>
                            <img src='$food_image' alt='$food_name'>
                            <h3>$food_name</h3>
                            <p>$food_description</p>
                            <p>Price: ₹$food_price</p>
                            <form onsubmit='event.preventDefault(); addToCart($food_id);'>
                                <input type='hidden' name='food_id' value='$food_id'>
                                <button type='submit' class='add-to-cart'>Add to Cart</button>
                            </form>
                          </div>";
                }
            } else {
                echo "<p>No food items available for this restaurant.</p>";
            }
            ?>
        </div>
    </div>

    <script>
        function addToCart(foodId) {
            const formData = new FormData();
            formData.append('food_id', foodId);
            formData.append('quantity', 1); // Default quantity to 1

            const xhr = new XMLHttpRequest();
            xhr.open("POST", "add_to_cart.php", true);
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4) {
                    if (xhr.status === 200) {
                        const response = xhr.responseText; // Get the plain text response
                        alert(response); // Show alert with the response message
                    } else {
                        alert("Error adding item to cart. Please try again."); // Handle error response
                    }
                }
            };
            xhr.send(formData);
        }
    </script>
	
</body>
</html>

<?php
// Close statements and connection
$food_stmt->close();
$conn->close();
?>