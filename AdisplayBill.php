<?php
// Configuration
define('DB_NAME', 'admin_dashboard');  // Change this to your database name
define('COLLECTION_NAME', 'bills');     // Change this to your collection name
define('MONGODB_URI', 'mongodb://localhost:27017'); // MongoDB connection URI

// MongoDB connection
try {
    $manager = new MongoDB\Driver\Manager(MONGODB_URI);
} catch (MongoDB\Driver\Exception\Exception $e) {
    error_log("MongoDB Connection Error: " . $e->getMessage());
    echo "Error connecting to the database. Please try again later.";
    exit(); // Exit if connection fails
}

// Fetch bills from MongoDB
try {
    $filter = []; // Add any filters if needed
    $query = new MongoDB\Driver\Query($filter);
    $cursor = $manager->executeQuery(DB_NAME . '.' . COLLECTION_NAME, $query);
    
    // Display bills in a table
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
       <div class="navbar">
        <a href="admin_login.php">Admin Login</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Asearch.php">Search User</a>
        <a href="Adelete.php">Delete User</a>
        <a href="UIdata.php">Insert&Update Records</a>
         <a href="GenerateBill.php">GenerateBill</a>
        <a href="Ainsert.php">Insert Data</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Displaypay.php"> User PaymentRecorder</a>
    </div>
        <title>View Bills</title>
        <link rel="stylesheet" href="AdisplayBill.css"> <!-- Include your CSS file for styling -->
    </head>
    <body>
        <div class="container">
            <h1>Bills List</h1>
            <table>
                <tr>
                    <th>Username</th>
                    <th>Customer ID</th>
                    <th>Meter ID</th>
                    <th>Units Consumed</th>
                    <th>Rate Per Unit</th>
                    <th>Total Amount</th>
                    <th>Bill Date</th>
                    <th>Due Date</th>
                </tr>';

    foreach ($cursor as $bill) {
        // Initialize dates as empty strings
        $billDate = '';
        $dueDate = '';

        // Check if bill_date exists and is an instance of UTCDateTime
        if (isset($bill->bill_date) && $bill->bill_date instanceof MongoDB\BSON\UTCDateTime) {
            $billDate = $bill->bill_date->toDateTime()->format('Y-m-d');
        }

        // Check if due_date exists and is an instance of UTCDateTime
        if (isset($bill->due_date) && $bill->due_date instanceof MongoDB\BSON\UTCDateTime) {
            $dueDate = $bill->due_date->toDateTime()->format('Y-m-d');
        }

        echo '<tr>
                <td>' . htmlspecialchars($bill->username) . '</td>
                <td>' . htmlspecialchars($bill->customer_id) . '</td>
                <td>' . htmlspecialchars($bill->meter_id) . '</td>
                <td>' . htmlspecialchars($bill->units_consumed) . '</td>
                <td>' . htmlspecialchars($bill->rate_per_unit) . '</td>
                <td>' . htmlspecialchars($bill->total_amount) . '</td>
                <td>' . $billDate . '</td>
                <td>' . $dueDate . '</td>
              </tr>';
    }

    echo '</table>
        </div>
    </body>
    </html>';
} catch (MongoDB\Driver\Exception\Exception $e) {
    error_log("MongoDB Fetch Error: " . $e->getMessage());
    echo "Error fetching data. Please try again later.";
}
?>
