<?php
// Configuration
define('DB_NAME', 'yourDatabase');  // Change this to your database name
define('COLLECTION_NAME', 'myCollection');  // Change this to your collection name
define('MONGODB_URI', 'mongodb://localhost:27017'); // MongoDB connection URI

// MongoDB connection
try {
    $manager = new MongoDB\Driver\Manager(MONGODB_URI);
} catch (MongoDB\Driver\Exception\Exception $e) {
    error_log("MongoDB Connection Error: " . $e->getMessage());
    echo "Error connecting to the database. Please try again later.";
    exit(); // Exit if connection fails
}

// Initialize variables
$paymentDetails = null;

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_id = $_POST['customer_id'];

    // Fetch payment details for the specific customer
    try {
        $filter = ['customer_id' => $customer_id]; // Filter by Customer ID
        $query = new MongoDB\Driver\Query($filter);
        $cursor = $manager->executeQuery(DB_NAME . '.' . COLLECTION_NAME, $query);

        // Fetch the first matching document
        $paymentDetails = current($cursor->toArray());
    } catch (MongoDB\Driver\Exception\Exception $e) {
        error_log("MongoDB Fetch Error: " . $e->getMessage());
        echo "Error fetching data. Please try again later.";
    }
}

// Display receipt-style payment details if available
echo '<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Payment Receipt</title>
   <link rel="stylesheet" href="viewpayU.css">
</head>
<body>

    <div class="receipt-container">
        <h1>Payment Receipt</h1>
        <form method="POST" action="">
            <label for="customer_id">Customer ID:</label>
            <input type="text" name="customer_id" required>
            <button type="submit">View Payment</button>
        </form>';

if ($paymentDetails) {
    echo '<div class="receipt">
            <h2>Receipt</h2>
            <p><strong>Username:</strong> ' . htmlspecialchars($paymentDetails->username) . '</p>
            <p><strong>Customer ID:</strong> ' . htmlspecialchars($paymentDetails->customer_id) . '</p>
            <p><strong>Card Number:</strong> ' . htmlspecialchars($paymentDetails->card_number) . '</p>
            <p><strong>Card Holder:</strong> ' . htmlspecialchars($paymentDetails->card_holder) . '</p>
            <p><strong>Expiration Date:</strong> ' . htmlspecialchars($paymentDetails->expiration_date) . '</p>
            <p><strong>Payment Date:</strong> ' . htmlspecialchars($paymentDetails->submitted_at->toDateTime()->format('Y-m-d H:i:s')) . '</p>
        </div>
        <div class="receipt-footer">
            <p>Thank you for your payment!</p>
        </div>';
} else {
    echo '<p>No payment found for this Customer ID.</p>';
}

echo '  </div>
</body>
</html>';
?>
