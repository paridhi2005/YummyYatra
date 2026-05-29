<?php
session_start();
include 'db.php'; // Include the database connection

// Initialize error message variable
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  
    $password = trim($_POST['password']);


      $email = trim($_POST["email"]); // Remove extra spaces
$email = strtolower($email); // Convert to lowercase

// Check if email ends with @banasthali.in
if (substr($email, -14) !== "@banasthali.in") {
    die("❌ Only Banasthali email IDs are allowed.");
}

    // Prepare and bind
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        // Verify the password using crypt()
        if (crypt($password, $user['password']) === $user['password']) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id']; // Store user ID in session
            $_SESSION['username'] = $user['firstname'] . ' ' . $user['lastname']; // Concatenate first and last name

            header("Location: homepage_after.php"); // Redirect to homepage
            exit(); // Stop further execution
        } else {
            $error_message = "Invalid password.";
        }
    } else {
        $error_message = "No user found with that email.";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - YummYatra</title>
    <!-- ✅ CSS directly in this file for full reference -->
    <style>
        /* General Styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #1e1e1e;
            color: white;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        /* Header */
        header {
            background-color: #ff6600;
            padding: 15px 0;
        }

        header h1 {
            margin: 0;
            font-size: 2rem;
            color: white;
        }

        /* Login Form */
        main {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 80vh;
            flex-direction: column;
        }

        form {
            background-color: #292929;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(255, 102, 0, 0.5);
            width: 350px;
            text-align: center;
        }

        label {
            display: block;
            text-align: left;
            margin: 10px 0 5px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ff6600;
            border-radius: 5px;
            background-color: #1e1e1e;
            color: white;
            font-size: 1rem;
        }

        input:focus {
            outline: none;
            border-color: #ffe70f;
            box-shadow: 0 0 5px #ffe70f;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #ff6600;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover {
            background-color: #ffe70f;
            color: #ff6600;
        }

        /* Error message */
        form p {
            margin-top: 10px;
            font-size: 0.95rem;
        }

        form p a {
            color: #ff6600;
            text-decoration: none;
            font-weight: bold;
        }

        form p a:hover {
            color: #ffe70f;
        }

        /* Footer */
        footer {
            background-color: #222;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>Yummy Yatra Login</h1>
    </header>

    <main>
        <form action="" method="POST" id="loginForm">
            <label for="email">Banasthali Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>
            <button type="submit">Login</button>
            <?php if ($error_message): ?>
                <p style="color: red;"><?php echo htmlspecialchars($error_message); ?></p>
            <?php endif; ?>
        </form>
        <p>Don't have an account? <a href="sign_up.html">Register here</a></p>
    </main>

    <footer>
        <p>&copy; 2025 Yummy Yatra</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>
