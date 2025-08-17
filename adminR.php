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

// Registration form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $username = $_POST['username'];
    $email_id = $_POST['email_id'];  // Capture email ID
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if ($password != $confirm_password) {
        $error_message = "Passwords do not match";
    } else {
        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Create a new admin document
        $admin = array(
            'username' => $username,
            'email_id' => $email_id,  // Include email in the document
            'password' => $hashedPassword
        );

        // Insert the admin document into the MongoDB collection
        $bulkWrite = new MongoDB\Driver\BulkWrite;
        $bulkWrite->insert($admin);
        $result = $manager->executeBulkWrite(DB_NAME . '.' . COLLECTION_NAME, $bulkWrite);

        // Check if the insertion was successful
        if ($result->getInsertedCount() > 0) {
            $success_message = "Registration successful!";
        } else {
            $error_message = "Registration failed";
        }
    }
}
?>

<!-- Registration form -->
<style>
    /* Global styles */
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        background-image: url('admin.png');
        background-size: cover;
        background-position: center;
        justify-content: center;
        height: 120vh;
        transition: background-color 0.3s ease;
        backdrop-filter: blur(3px); 
    }

    h1, h2, h3, h4, h5, h6 {
        color: white;
        margin-bottom: 10px;
    }

    label {
        display: block;
        margin-bottom: 10px;
        color: white;
        font-size: 20px;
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
        width: 35%;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 15px;
    }

    input[type="submit"]:hover {
        background-color: #3e8e41;
        border-radius: 5px;
        width: 35%;
    }

    /* Registration form styles */
    .registration-form {
        max-width: 300px;
        margin: 40px auto;
        padding: 20px;
        border: 1px solid #ccc;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(3px); 
    }

    .registration-form label {
        margin-bottom: 10px;
    }

    .registration-form input[type="text"], .registration-form input[type="password"] {
        margin-bottom: 20px;
    }
</style>

<div class="registration-form">
    <center><h1>Registration</h1></center>
    <form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username"><br><br>
        <label for="email_id">Email ID:</label>
        <input type="text" id="email_id" name="email_id"><br><br> <!-- New field for email -->
        <label for="password">Password:</label>
        <input type="password" id="password" name="password"><br><br>
        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password"><br><br>
        <input type="submit" name="register" value="Register">
    </form>

    <!-- Alert messages for success or error -->
    <?php if (isset($error_message)) { ?>
        <script>alert('<?php echo $error_message; ?>');</script>
    <?php } elseif (isset($success_message)) { ?>
        <script>
            alert('<?php echo $success_message; ?>');
            window.location.href = "admin_login.php";
        </script>
    <?php } ?>
</div>
