<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Dashboard - YummYatra</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css"> <!-- Font Awesome CDN -->
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
         h1 {
            background-color:black;
            color: white;
            height:60px;
       }
        header {
            background:black;
            color: #fff;
            padding: 10px 0;
            text-align: center;
            position: relative; /* Added for positioning the nav */
        }
        .header-image img {
            width: 90%;
            max-width: 1600px;
        }
        .header-image {
            flex: 1 1 400px;
            padding: 30px;
        }
        * {
                padding: 0;
                margin: 0;
                box-sizing: border-box;
        }
        nav {
            position: absolute; /* Positioning the nav */
            top: 10px;
            right: 20px;
        }
        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            padding: 8px 15px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        nav a:hover {
            background-color: #ff5722; /* Orange color on hover */
        }
        nav i {
            margin-right: 5px; /* Space between icon and text */
        }
        main {
            padding: 20px;
            text-align: center;
        }
        h2 {
            margin-top: 20px;
            color: #333;
        }
        .circle-container {
            display: flex;
            justify-content: center;
            margin: 40px 0;
        }
        .circle {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            background-color: #ff3f00;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 30px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s, transform 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        .circle:hover {
            background-color: #f1948a;
            transform: scale(1.05); /* Slightly enlarge on hover */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        img {
            max-width: 100px;
            height: auto;
        }
        footer {
            text-align: center;
            padding: 10px 0;
            background: #333;
            color: #fffffc;
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>
<body>
    <header>
        <div><h1><a href="vendor_profile.php">YummyYatra</a> Vendor Dashboard</h1></div>
        <nav>
            <a href="vendor_profile.php"><i class="fas fa-user"></i>Profile</a> <!-- Profile link with icon -->
            <a href="vendor_logout.php"><i class="fas fa-sign-out-alt"></i>Logout</a> <!-- Logout link with icon -->
        </nav>
        <div class="header-image">
            <img src="zhero/swagat.png" alt="Header Image" id="hero-img" />
        </div>
        </header>
    <main>
        <h2>Vendor Options</h2>
        <div class="circle-container">
            <a href="view_order.php" class="circle">View Orders</a>
            <a href="add_food.html" class="circle">Add Food</a>
            <a href="manage_food.php" class="circle">Modify Food</a>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 YummYatra</p>
    </footer>
</body>
</html>