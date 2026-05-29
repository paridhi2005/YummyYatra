<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php"); // Redirect to login page if not logged in
    exit();
}

// Fetch popular restaurants from the vendors table
$query = "SELECT restaurant_name, logo FROM vendors";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yummy Yatra</title>
    <link rel="stylesheet" href="homepage_after.css"><!-- css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .slider {
            position: relative;
            width: 100%;
            max-width: 1600px; /* Adjust as needed */
            overflow: hidden; /* Hide overflow */
            margin: auto; /* Center the slider */
        }

        .slide {
            width: 100%;
            display: none; /* Hide all slides by default */
            transition: opacity 1s ease-in-out; /* Smooth transition */
        }

            .slide.active {
                display: block; /* Show the active slide */
            }
              body {
        font-family: Arial, sans-serif;
        background-color: #f8f8f8;
        margin: 0;
        padding: 20px;
    }

    .recommendations {
        max-width: 1200px;
        margin: 0 auto;
        padding: 20px;
    }

    .recommendations h2 {
        text-align: center;
        margin-bottom: 30px;
        color: #333;
    }

    .card {
        display: inline-block;
        width: calc(20% - 20px); /* Four cards per row with spacing */
        margin: 10px; /* Space between cards */
        background-color: white;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        overflow: hidden; /* Ensures the border radius is applied to the image */
        text-align: center;
        transition: transform 0.3s; /* Smooth hover effect */
    }

    .card img {
        width: 100%; /* Make image responsive */
        height: auto; /* Maintain aspect ratio */
    }

    .card:hover {
        transform: scale(1.05); /* Slightly enlarge the card on hover */
    }

    .category-btn {
        display: inline-block;
        padding: 10px 15px;
        background-color: #007BFF; /* Bootstrap primary color */
        color: white;
        text-decoration: none;
        border-radius: 5px;
        margin-top: 10px;
        transition: background-color 0.3s; /* Smooth hover effect */
    }

    .category-btn:hover {
        background-color: #0056b3; /* Darker shade on hover */
    }
    </style>
</head>

<body>

    <div class="announcement-bar">
        <div class="announcement-text">
            <p>Welcome to our Food Ordering Service! Enjoy delicious meals delivered to your doorstep.</p>
            
        </div>
    </div>

    <!-- Header with search and user options -->
   <div class="header">
    <a href="#" class="toHome logo">
        <h2 style="font-family:cursive;color:white;">YUMMY YATRA</h2>
    </a>
    <div class="find-bar">
        <form action="search_result.php" method="GET">
            <input type="text" name="query" placeholder="Find Pizza, Burger and many more..." required>
            <button type="submit" class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
    </div>

    <div class="auth-buttons">
        <span class="user-greeting">Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></span>
        <a href="cart.php" class="cart-btn"><i class="fa-solid fa-shopping-cart"></i> Cart</a>
        <a href="profile.php" class="profile-btn"><i class="fa-solid fa-user"></i> Profile</a>
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i>Logout</a>
    </div>
</div>

    <!-- Hero section with image slider -->
<div class="hero">
    <div class="slider">
        <img class="slide active" src="../vhome/zhero/pic2.png" alt="Image 1">
        <img class="slide" src="../vhome/zhero/burger1.png" alt="Image 2">
        <img class="slide" src="../vhome/zhero/pic1.png" alt="Image 3">
        <img class="slide" src="../vhome/zhero/pic3.png" alt="Image 4">
    </div>
</div>

    <!-- Popular Restaurants -->
    <div class="popular-restaurants">
        <h2>Popular Restaurants</h2>
        <div class="restaurant-list">
            <?php
            // Check if there are any restaurants
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    $restaurant_name = htmlspecialchars($row['restaurant_name']);
                    $logo = htmlspecialchars($row['logo']);
                    echo "<button class='restaurant-btn' onclick=\"window.location.href='menu.php?restaurant=$restaurant_name'\" style='background-image: url(\"$logo\");'>
                            <span class='restaurant-name'>$restaurant_name</span>
                          </button>";
                }
            } else {
                echo "<p>No popular restaurants available at the moment.</p>";
            }
            ?>
        </div>
    </div>

    <!-- Fresh recommendations section -->
   <div class="recommendations">
    <h2>Popular Dishes</h2>
    
    <div class="card">
        <a href="menu_na.php?query=chinese">
            <img src="pic/chinese.png" alt="Chinese">
            <center><span class="category-btn">Chinese</span></center>
        </a>
    </div>

    <div class="card">
        <a href="menu_na.php?query=snacks">
            <img src="pic/snacks.png" alt="Snacks">
            <center><span class="category-btn">Snacks</span></center>
        </a>
    </div>

    <div class="card">
        <a href="menu_na.php?query=pizza">
            <img src="pic/pizza.png" alt="Pizza">
            <center><span class="category-btn">Pizza</span></center>
        </a>
    </div>
    
    <div class="card">
        <a href="menu_na.php?query=pasta">
            <img src="pic/pasta.png" alt="Pasta">
            <center><span class="category-btn">Pasta</span></center>
        </a>
    </div>
    
    <div class="card">
        <a href="menu_na.php?query=rolls">
            <img src="pic/tikkaroll.jpg" alt="Rolls">
            <center><span class="category-btn">Rolls</span></center>
        </a>
    </div>
    
    <div class="card">
        <a href="menu_na.php?query=macaroni">
            <img src="pic\macroni.jpg" alt="Macaroni">
            <center><span class="category-btn">Macaroni</span></center>
        </a>
    </div>
    
    <div class="card">
        <a href="menu_na.php?query=south_indian">
            <img src="pic/southindian.png" alt="South Indian">
            <center><span class="category-btn">South Indian</span></center>
        </a>
    </div>
    
    <div class="card">
        <a href="menu_na.php?query=chapati">
            <img src="pic/Tandoori.jpg" alt="Chapati">
            <center><span class="category-btn">Chapati</span></center>
        </a>
    </div>
    
    <div class="card">
        <a href="menu_na.php?query=beverage">
            <img src="pic/beverages.png" alt="Beverages">
            <center><span class="category-btn">Beverages</span></center>
        </a>
    </div>

    <div class="card">
        <a href="menu_na.php?query=dessert">
            <img src="pic/Gulab.jpg" alt="Dessert">
            <center><span class="category-btn">Dessert</span></center>
        </a>
    </div>
</div>


    <!-- Footer Section -->
    <div class="foot">
        <!-- Footer About Section -->
        <div class="footer-about">
            <h3>Yummy Yatra</h3>
            <p>One-stop solution to easily order food items within the Banasthali community. Convenient and hassle-free delivery at your doorstep.</p>
        </div>
        <div class="footer-container">
            <!-- Footer Links Section -->
            <div class="footer-links">
                <h3>Quick Links</h3>
                <div class="Q-links">
                    <a href="homepage_after.php"><i class="fa-solid fa-house"></i>Home</a>
                    <a href="#"><i class="fa-solid fa-house"></i>Orders</a>
                    <a href="#"><i class="fa-solid fa-headset"></i>Support</a>
                    <a href="aboutUs.html"><i class="fa-regular fa-address-card"></i>About</a>
                </div>
            </div>

            <!-- Footer Contact Section -->
            <div class="footer-contact">
                <h3>Contact Us</h3>
                <p><i class="fa-solid fa-envelope"></i> support@yummyyatra.com</p>
                <p><i class="fa-solid fa-map-marker-alt"></i> Banasthali Vidyapith, Rajasthan</p>
            </div>
        </div>

        <!-- Footer Copyright Section -->
        <div class="footer-bottom">
            <p>&copy; 2025 Yummy Yatra. All rights reserved.</p>
        </div>
    </div>

    <script src="homepage.js"></script>
    <script>
        function openMenu(restaurant) {
            window.location.href = 'menu.php?restaurant=' + encodeURIComponent(restaurant); // Redirect to the restaurant's menu page
        }
    </script>
    <script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');
    const totalSlides = slides.length;

    // Function to show the current slide
    function showSlide(index) {
        slides.forEach((slide, i) => {
            slide.classList.remove('active');
            if (i === index) {
                slide.classList.add('active');
            }
        });
    }

    // Automatic slide change every 4 seconds
    setInterval(() => {
        currentSlide = (currentSlide + 1) % totalSlides; // Move to the next slide
        showSlide(currentSlide);
    }, 4000);

    // Show the first slide initially
    showSlide(currentSlide);
    </script>

</body>
</html>