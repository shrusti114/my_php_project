<?php
// Start the session
session_start();

// Configuration
define('DB_NAME', 'admin_dashboard');
define('COLLECTION_NAME', 'bills');
define('MONGODB_URI', 'mongodb://localhost:27017');

// MongoDB connection
try {
    $manager = new MongoDB\Driver\Manager(MONGODB_URI);
} catch (MongoDB\Driver\Exception\Exception $e) {
    error_log("Error connecting to MongoDB: " . $e->getMessage());
    exit;
}

// Fetch all bills from the MongoDB collection
try {
    $filter = [];
    $options = [];
    $query = new MongoDB\Driver\Query($filter, $options);
    $cursor = $manager->executeQuery(DB_NAME . '.' . COLLECTION_NAME, $query);

    $bills = [];
    foreach ($cursor as $bill) {
        $bills[] = $bill;
    }

    // Store the bills in the session
    $_SESSION['bills'] = $bills;

} catch (MongoDB\Driver\Exception\Exception $e) {
    error_log("Error fetching data from MongoDB: " . $e->getMessage());
    exit;
}

// Redirect to display the bills
header("Location: display_bills.php");
exit;
?>