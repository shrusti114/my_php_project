<?php
// MongoDB connection
try {
    // Connect to MongoDB
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Collect form data and sanitize it
        $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
        $customer_id = filter_input(INPUT_POST, 'customer_id', FILTER_SANITIZE_STRING);
        $meter_id = filter_input(INPUT_POST, 'meter_id', FILTER_SANITIZE_STRING);
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = filter_input(INPUT_POST, 'password');

        // Validate required fields
        if (empty($username) || empty($customer_id) || empty($meter_id) || empty($email) || empty($password)) {
            die("All fields are required.");
        }

        // Check if email already exists (optional)
        $query = new MongoDB\Driver\Query(['email' => $email]);
        $existingUsers = $manager->executeQuery('yourDatabase.yourCollection', $query);
        if ($existingUsers->toArray()) {
            die("Email already exists.");
        }

        // Output raw password for debugging (REMOVE in production)
        echo "Raw password: " . htmlspecialchars($password) . "<br>";

        // Prepare the document to insert
        $bulk = new MongoDB\Driver\BulkWrite;
        $document = [
            'username' => $username,
            'customer_id' => $customer_id,
            'meter_id' => $meter_id,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT), // Hash the password
            'submitted_at' => new MongoDB\BSON\UTCDateTime()
        ];

        // Insert the document into the collection
        $bulk->insert($document);
        $result = $manager->executeBulkWrite('yourDatabase.yourCollection', $bulk);

        // Redirect to login page upon success
        header("Location: login.php");
        exit();
    }
} catch (MongoDB\Driver\Exception\Exception $e) {
    // Log the error for debugging (optional)
    error_log("MongoDB Error: " . $e->getMessage());
    echo "Error: Unable to connect to the database. Please try again later.";
}
?>
