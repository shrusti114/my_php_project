<?php
// Configuration
define('DB_NAME', 'admin_dashboard');
define('COLLECTION_NAME', 'admins');
define('MONGODB_URI', 'mongodb://localhost:27017');

// MongoDB connection
try {
    $manager = new MongoDB\Driver\Manager(MONGODB_URI);
} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "Error: ", $e->getMessage();
}

// Login form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query the MongoDB collection to find the admin document
    $filter = ['username' => $username];
    $query = new MongoDB\Driver\Query($filter);
    $result = $manager->executeQuery(DB_NAME . '.' . COLLECTION_NAME, $query);

    // Check if the admin document exists
    $admin = $result->toArray();
    if (count($admin) > 0) {
        // Verify the password
        if (password_verify($password, $admin[0]->password)) {
            // Login successful, redirect to the next page
            $success_message = "Login successful!";
            $redirect_url = "dashboard.php"; // Replace with your dashboard URL
        } else {
            $error_message = "Invalid password";
        }
    } else {
        $error_message = "Invalid username";
    }
}
?>

<!-- Login form -->
<style>
    /* Global styles */

    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        background-image:url('love1.jpeg');
        background-size: cover;
    background-position: center;
    justify-content: center;
    height: 120vh;
    transition: background-color 0.3s ease;
	backdrop-filter: blur(3px); 
    }
    .navbar {
            background-color: #333;
            overflow: hidden;
            width: 100%;
        }
        
        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 16px 24px;
            text-decoration: none;
        }
        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }
    h1, h2, h3, h4, h5, h6 {
        color: #333;
        margin-bottom: 10px;
    }

    label {
        display: block;
        margin-bottom: 10px;
    }

    input[type="text"], input[type="password"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
    }

    input[type="submit"] {
        background-color: #4CAF50;
        color: #fff;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }

    input[type="submit"]:hover {
        background-color: #3e8e41;
    }

    /* Login form styles */

    .login-form {
        max-width: 300px;
        margin: 40px auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .login-form label {
        margin-bottom: 10px;
    }

    .login-form input[type="text"], .login-form input[type="password"] {
        margin-bottom: 20px;
    }
</style>
<html>
    <body>
    <div class="navbar">
        <a href="adminR.php">Registration</a>
       
    </div>
<div class="login-form">
    <center>  <h1>Login</h1></center>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"><br><br>
        <label for="password">Password:</label>
        <input type="text" id="password" name="password"><br><br>
        <input type="submit" name="login" value="Login">
    </form>
    <?php if (isset($error_message)) { ?>
        <script>alert('<?php echo $error_message; ?>');</script>
    <?php } elseif (isset($success_message)) { ?>
        <script>
            alert('<?php echo $success_message; ?>');
             window.location.href = "DISPLAY.php";
        </script>
    <?php } ?>
</div>
</body>
</html>