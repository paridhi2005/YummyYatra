<?php
session_start();
include 'db.php'; // Include your database connection

// Fetch the food item details if an ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM food_items WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $food_item = $result->fetch_assoc();
    } else {
        echo "No food item found.";
        exit();
    }
} else {
    echo "No ID provided.";
    exit();
}

// Handle form submission for editing the food item
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category']; // Get the category from the form

    // Handle file upload if a new image is provided
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["image"]["name"]);
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Check if a new image is uploaded
    if ($_FILES["image"]["error"] == UPLOAD_ERR_OK) {
        // Check if image file is a valid image
        $check = getimagesize($_FILES["image"]["tmp_name"]);
        if ($check === false) {
            die("File is not an image.");
        }

        // Move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            // Update the food item with the new image
            $stmt = $conn->prepare("UPDATE food_items SET name=?, description=?, price=?, category=?, image=? WHERE id=?");
            $stmt->bind_param("ssdssi", $name, $description, $price, $category, $targetFile, $id);
        } else {
            echo "Sorry, there was an error uploading your file.";
            exit();
        }
    } else {
        // If no new image is uploaded, just update the other fields
        $stmt = $conn->prepare("UPDATE food_items SET name=?, description=?, price=?, category=? WHERE id=?");
        $stmt->bind_param("ssdsi", $name, $description, $price, $category, $id);
    }

    if ($stmt->execute()) {
        echo "Food item updated successfully.";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and redirect
    $stmt->close();
    header("Location: manage_food.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Food Item - YummYatra</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Edit Food Item</h1>
    </header>

    <main>
        <form action="" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($food_item['id']); ?>">
            <label for="name">Food Item Name:</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($food_item['name']); ?>" required>
            <label for="description">Description:</label>
            <textarea id="description" name="description" required><?php echo htmlspecialchars($food_item['description']); ?></textarea>
            <label for="price">Price:</label>
            <input type="number" id="price" name="price" step="0.01" value="<?php echo htmlspecialchars($food_item['price']); ?>" required>
            <label for="category">Category:</label>
            <select id="category" name="category" required>
                <option value="">Select a Category</option>
                <option value="rolls" <?php if ($food_item['category'] == 'rolls') echo 'selected'; ?>>Rolls</option>
                <option value="snacks" <?php if ($food_item['category'] == 'snacks') echo 'selected'; ?>>Snacks</option>
                <option value="chinese" <?php if ($food_item['category'] == 'chinese') echo 'selected'; ?>>Chinese</option>
                <option value="macaroni" <?php if ($food_item['category'] == 'macaroni') echo 'selected'; ?>>Macaroni</option>
                <option value="pasta" <?php if ($food_item['category'] == 'pasta') echo 'selected'; ?>>Pasta</option>
                <option value="rice" <?php if ($food_item['category'] == 'rice') echo 'selected'; ?>>Rice</option>
                <option value="south_indian" <?php if ($food_item['category'] == 'south_indian') echo 'selected'; ?>>South Indian</option>
                <option value="pizza" <?php if ($food_item['category'] == 'pizza') echo 'selected'; ?>>Pizza</option>
                <option value="beverage" <?php if ($food_item['category'] == 'beverage') echo 'selected'; ?>>Beverage</option>
                <option value="dessert" <?php if ($food_item['category'] == 'dessert') echo 'selected'; ?>>Dessert</option>
                <option value="thali" <?php if ($food_item['category'] == 'thali') echo 'selected'; ?>>Thali</option>
                <option value="vegetable" <?php if ($food_item['category'] == 'vegetable') echo 'selected'; ?>>Vegetables</option>
                <option value="chapati" <?php if ($food_item['category'] == 'chapati') echo 'selected'; ?>>Chapati</option>
            </select>
            <label for="image">Image:</label>
            <input type="file" id="image" name="image" accept="image/*">
            <img src="<?php echo htmlspecialchars($food_item['image']); ?>" alt="<?php echo htmlspecialchars($food_item['name']); ?>" width="100">
            <button type="submit">Update Food Item</button>
        </form>
    </main>

    <footer>
        <p>&copy; 2023 YummYatra</p>
    </footer>
</body>
</html>