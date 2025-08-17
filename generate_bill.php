<?php
// Configuration
define('DB_NAME', 'admin_dashboard');  // Change this to your database name
define('COLLECTION_NAME', 'bills');     // Change this to your collection name
define('MONGODB_URI', 'mongodb://localhost:27017'); // MongoDB connection URI

// MongoDB connection
try {
    $manager = new MongoDB\Driver\Manager(MONGODB_URI);
} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "Error connecting to MongoDB: ", $e->getMessage();
    exit(); // Exit if connection fails
}

// Bill generation form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $username = htmlspecialchars(trim($_POST['username']));
    $customer_id = htmlspecialchars(trim($_POST['customer_id']));
    $meter_id = htmlspecialchars(trim($_POST['meter_id']));
    $units_consumed = filter_var($_POST['units'], FILTER_VALIDATE_INT);
    $rate_per_unit = filter_var($_POST['rate'], FILTER_VALIDATE_FLOAT);
    $total_amount = filter_var($_POST['total'], FILTER_VALIDATE_FLOAT);
    $bill_date = htmlspecialchars(trim($_POST['bill_date'])); // New field for bill date
    $due_date = htmlspecialchars(trim($_POST['due_date']));   // New field for due date

    // Validate input
    if (!$username || !$customer_id || !$meter_id || $units_consumed === false || $rate_per_unit === false || $total_amount === false || !$bill_date || !$due_date) {
        echo "Invalid input. Please fill out all fields correctly.";
        exit();
    }

    // Create a new bill document
    $bill = array(
        'username' => $username,
        'customer_id' => $customer_id,
        'meter_id' => $meter_id,
        'units_consumed' => $units_consumed,
        'rate_per_unit' => $rate_per_unit,
        'total_amount' => $total_amount,
        'bill_date' => new MongoDB\BSON\UTCDateTime(strtotime($bill_date) * 1000), // Convert to MongoDB UTCDateTime
        'due_date' => new MongoDB\BSON\UTCDateTime(strtotime($due_date) * 1000),   // Convert to MongoDB UTCDateTime
        'submitted_at' => new MongoDB\BSON\UTCDateTime(), // Add timestamp
    );

    // Insert the bill document into the MongoDB collection
    try {
        $bulkWrite = new MongoDB\Driver\BulkWrite;
        $bulkWrite->insert($bill);
        $result = $manager->executeBulkWrite(DB_NAME . '.' . COLLECTION_NAME, $bulkWrite);

        // Check if the insertion was successful
        if ($result->getInsertedCount() > 0) {
            header("Location: AdisplayBill.php"); // Redirect to the payment page
            exit();
        } else {
            echo "Error generating or inserting bill into database.";
        }
    } catch (MongoDB\Driver\Exception\Exception $e) {
        echo "Error inserting data: " . $e->getMessage();
    }
}
?>
