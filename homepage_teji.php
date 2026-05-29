<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yummy Yatra</title>
    <link rel="stylesheet" href="homepage.css"><!-- css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" integrity="sha512-Kc323vGBEqzTmouAECnVceyQqyqdsSiqLQISBL29aUW4U/M7pSPA/gEUZQqv1cwx4OnYxTxve5UMg5GT6L4JJg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>


	<div class="announcement-bar">
            <div id="announcement-text">Welcome to our store!</div>
    </div>
   
    <!-- Main content of your website goes here -->

    
    <!-- Header with search and sell button -->
    <div class="header">
	
        <a href="#" class="toHome logo">
            <h2 style="font-family:cursive;">YUMMY YATRA</h2>
        </a>
		
        <div class="find-bar">
            <input type="text" placeholder="Find Pizza, Burger and many more...">
            <button class="search-icon"><i class="fa-solid fa-magnifying-glass"></i></button>
        </div>


        <div class="auth-buttons">
            <a href="vendorsHome.html" class="sell-btn">Partner with us</a>
            <a href="login.php" class="login">Sign In</a>
            <!-- <a href="sign_in.html" class="logout">Logout</a> -->
        </div>
    </div>

    <!-- <div class="auth-buttons">
        <iframe src="auth_buttons.php" frameborder="0" style="border: 2px soild rgb(253, 11, 11); width: 150px; height: 40px;" class="login"></iframe>
        <a href="sell.html" class="sell-btn">+ SELL</a>
    </div> -->
    <!-- navbar -->
    <!-- Categories section
    <div class="categories">
        <div class="all-cat">
            <select>
                <option>All CATEGORIES</option>
                <option>Role</option>
                <option>Pizza</option>
                <option>Burger</option>
                <option>Chowmein</option>
                <option>Pulao</option>
            </select>
        </div>
    </div>
        -->
    <!-- Hero section with image slider (fixed) -->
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
			include 'db.php'; // Include your database connection

			// Fetch popular restaurants from the vendors table
			$query = "SELECT restaurant_name, logo FROM vendors";
			$result = $conn->query($query);
            // Check if there are any restaurants
            if ($result->num_rows > 0) {
                // Output data of each row
                while ($row = $result->fetch_assoc()) {
                    $restaurant_name = htmlspecialchars($row['restaurant_name']);
                    $logo = htmlspecialchars($row['logo']);
                    echo "<button class='restaurant-btn' onclick=\"openMenu('$restaurant_name')\" style='background-image: url(\"$logo\");'>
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

        <!-- Example recommendation card 1 -->
        <div class="card">
            <img src="../vhome/zhero/chowmin.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>

        <!-- Example recommendation card 2 -->
        <div class="card">
            <img src="../vhome/zhero/burgerplatter.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>

        <!-- Example recommendation card 3 -->
        <div class="card">
            <img src="../vhome/zhero/pizza2.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>

        <!-- Example recommendation card 4 -->
        <div class="card">
            <img src="../vhome/zhero/fries.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>
        <!-- Example recommendation card 1 -->
        <div class="card">
            <img src="../vhome/zhero/golgappa.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>

        <!-- Example recommendation card 2 -->
        <div class="card">
            <img src="../vhome/zhero/pasta2.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>

        <!-- Example recommendation card 3 -->
        <div class="card">
            <img src="../vhome/zhero/samosa.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>

        <!-- Example recommendation card 1 -->
        <div class="card">
            <img src="../vhome/zhero/pulao.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>

        <!-- Example recommendation card 2 -->
        <div class="card">
            <img src="../vhome/zhero/roll.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>

        <!-- Example recommendation card 3 -->
        <div class="card">
            <img src="../vhome/zhero/shake.jpg" alt="Fan">
            <center><button>More</button></center>
        </div>
    </div>

    <!-- Footer Section -->
    <div class="foot">


        <!-- Footer About Section -->
        <div class="footer-about">
            <h3>Yummy Yatra</h3>
            <p> One-stop solution to easily order food items within the Banasthali community. Convenient and hassle-free delivery at your doorstep.</p>
        </div>
        <div class="footer-container">
            <!-- Footer Links Section -->
            <div class="footer-links">
                <h3>Quick Links</h3>
                <div class="Q-links">
                    <a href="#"><i class="fa-solid fa-house"></i>Home</a>
                    <a href="#"><i class="fa-solid fa-list"></i>Categories</a>
                    <a href="#"><i class="fa-solid fa-indian-rupee-sign"></i>Order</a>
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
            <p>&copy; 2025 YummyYatra. All rights reserved.</p>
        </div>
    </div>
	<script src="announcement.js"></script>
	<script src="hero_moving.js"></script>
   <!-- <script src="homepage.js"></script>-->
    <script>
        function openMenu(restaurant) {
            window.location.href = restaurant + "_menu.php";
        }
    </script>
    <!-- <script src="logout.js"></script> -->
</body>
</html>

