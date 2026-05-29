<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the search query is set
$search_query = '';
if (isset($_GET['query'])) {
    $search_query = $_GET['query'];
    $search_query_param = "%" . $search_query . "%"; // Prepare for LIKE query

    // Fetch food items matching the search query along with restaurant names
    $query = "SELECT f.*, v.restaurant_name 
              FROM food_items f 
              JOIN vendors v ON f.vendor_id = v.id 
              WHERE f.name LIKE ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $search_query_param);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Redirect to homepage if no query is set
    header("Location: homepage.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - Yummy Yatra</title>
    <link rel="stylesheet" href="homepage.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        /* Add your CSS styles here */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f8f8;
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #ff6347; /* Tomato color */
            color: white;
            padding: 15px;
            text-align: center;
        }

        .header .logo {
            text-decoration: none;
            color: white;
        }

        .auth-buttons {
            margin-top: 10px;
        }

        .auth-buttons a {
            color: white;
            margin: 0 10px;
            text-decoration: none;
        }

        .search-results {
            padding: 20px;
            max-width: 1200px; /* Limit the width of the results */
            margin: auto; /* Center the results */
        }

        .search-results h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .search-form {
            text-align: center;
            margin-bottom: 20px;
        }

        .search-form input[type="text"] {
            padding: 10px;
            width: 300px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .search-form button {
            padding: 10px 15px;
            background-color: #ff6347; /* Tomato color */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 5px;
        }

        .search-form button:hover {
            background-color: #e5533d; /* Darker shade on hover */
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

        footer {
            text-align: center;
            padding: 20px;
            background-color: #ff6347; /* Tomato color */
            color: white;
            position: relative;
            bottom: 0;
            width: 100%;
        }

        .food-item button {
            padding: 10px 15px;
            background-color: #28a745; /* Green color */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
            font-size: 16px; /* Increase font size */
        }

        .food-item button:hover {
            background-color: #218838; /* Darker green on hover */
            transform: scale(1.05); /* Slightly enlarge on hover */
        }

        .food-item button:focus {
            outline: none; /* Remove outline on focus */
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
            <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i>Logout</a>
        </div>
    </div>

    <div class="search-results">
        <div class="search-form">
            <form action="search_result.php" method="GET">
                <input type="text" name="query" placeholder="Search for food items..." value="<?php echo htmlspecialchars($search_query); ?>">
                <button type="submit">Search</button>
            </form>
        </div>
        <h2>Search Results for "<?php echo htmlspecialchars($search_query); ?>"</h2>
        <div class="results-list">
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $food_name = htmlspecialchars($row['name']);
                    $food_price = htmlspecialchars($row['price']);
                    $food_image = htmlspecialchars($row['image']);
                    $food_description = htmlspecialchars($row['description']);
                    $restaurant_name = htmlspecialchars($row['restaurant_name']); // Get restaurant name
                    $food_id = htmlspecialchars($row['id']); // Assuming there's an ID for each food item
                    echo "<div class='food-item'>
                            <img src='$food_image' alt='$food_name'>
                            <h3>$food_name</h3>
                            <p>$food_description</p>
                            <p>Restaurant: $restaurant_name</p> <!-- Display restaurant name -->
                            <p>Price: ₹$food_price</p>
                            <form onsubmit='event.preventDefault(); addToCart($food_id);'>
                                <input type='hidden' name='food_id' value='$food_id'>
                                <button type='submit'>Add to Cart</button>
                            </form>
                          </div>";
                }
            } else {
                echo "<p>No results found for your search.</p>";
            }
            ?>
        </div>
    </div>

    <footer>
        <p>&copy; 2025 Yummy Yatra. All rights reserved.</p>
    </footer>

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