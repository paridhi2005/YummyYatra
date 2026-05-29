<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the vendor is logged in
if (!isset($_SESSION['vendor_id'])) {
    header("Location: vendor_login.php");
    exit();
}

// Get vendor ID from session
$vendor_id = $_SESSION['vendor_id'];

// Fetch vendor data
$query = "SELECT * FROM vendors WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $vendor_id);
$stmt->execute();
$result = $stmt->get_result();
$vendor = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Profile - YummYatra</title>
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:white;
            color: white;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        
         h1 {
            background-color:black;
            color:#fb8c00; ;
            height:40px;
       }
        header {
            background:#ff5722;
            color: #fb8c00; 
            padding: 10px 0;
            text-align: center;
            position: relative; /* Added for positioning the nav */
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f1948a;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color:black;
        }
        label {
            display: block;
            margin: 10px 0 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px;
            background-color: #ff5722; /* Orange button */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #fb8c00; /* Darker orange on hover */
        }
        a:hover {
            color:yellow; /* Darker orange on hover */
        }
        form{
            background-color:black;
        }
    </style>
</head>
<body>
    <header>
    <div><h1><a href="vendor_dashboard.php">YummyYatra</a></h1></div>
    </header>
    <div class="container">
        <h2><b>Vendor Profile</b></h2>
        <form action="update_profile_vendor.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="vendor_id" value="<?php echo $vendor['id']; ?>">
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($vendor['name']); ?>" required>

            <label for="restaurant_name">Restaurant Name:</label>
            <input type="text" id="restaurant_name" name="restaurant_name" value="<?php echo htmlspecialchars($vendor['restaurant_name']); ?>" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($vendor['email']); ?>" required>

            <label for="logo">Upload Logo:</label>
            <input type="file" id="logo" name="logo" accept="image/*">

            <?php if ($vendor['logo']): ?>
                <div>
                    <h4>Current Logo:</h4>
                    <img src="<?php echo htmlspecialchars($vendor['logo']); ?>" alt="Restaurant Logo" style="max-width: 100px; height: auto;">
                </div>
            <?php endif; ?>

            <button type="submit">Update Profile</button>
        </form>
    </div>
</body>
</html>