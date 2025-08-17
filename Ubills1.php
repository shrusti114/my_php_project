<?php
// Configuration
define('DB_NAME', 'admin_dashboard');  // Change this to your database name
define('COLLECTION_NAME', 'bills');     // Change this to your collection name
define('MONGODB_URI', 'mongodb://localhost:27017'); // MongoDB connection URI

// Start session
session_start();

// MongoDB connection
try {
    $manager = new MongoDB\Driver\Manager(MONGODB_URI);
} catch (MongoDB\Driver\Exception\Exception $e) {
    error_log("MongoDB Connection Error: " . $e->getMessage());
    echo "Error connecting to the database. Please try again later.";
    exit(); // Exit if connection fails
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['customer_id'])) {
    // Get customer_id from the form
    $customer_id = trim($_POST['customer_id']);
    
    // Validate customer_id
    if (!empty($customer_id)) {
        // Store customer_id in session
        $_SESSION['customer_id'] = $customer_id;
    }
}

// Check if user is logged in
if (isset($_SESSION['customer_id'])) {
    // Fetch bills for the logged-in customer
    try {
        $filter = ['customer_id' => $_SESSION['customer_id']]; // Filter by customer_id
        $query = new MongoDB\Driver\Query($filter);
        $cursor = $manager->executeQuery(DB_NAME . '.' . COLLECTION_NAME, $query);

        // Display bills in an invoice format
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Invoice</title>
            <link rel="stylesheet" href="com.css"> <!-- Link to your CSS file -->
        </head>
        <body>
            <div class="invoice">
                <header>
                    <h1>WattSaver Electric Company</h1>
                   <center> <h1>Invoice</h1></center>
                </header>
                <div class="customer-details">
                    <h2>Customer Details</h2>
                    <p><strong>Customer ID:</strong> ' . htmlspecialchars($_SESSION['customer_id']) . '</p>
                    <p><strong>Date:</strong> ' . date('Y-m-d') . '</p>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Username</th>
                            <th>Meter ID</th>
                            <th>Units Consumed</th>
                            <th>Rate Per Unit</th>
                            <th>Total Amount</th>
                            <th>Bill Date</th>
                            <th>Due Date</th>
                        </tr>
                    </thead>
                    <tbody>';

        // Check if there are bills for the customer
        if ($cursor->isDead()) {
            echo '<tr><td colspan="7">No bills found for Customer ID: ' . htmlspecialchars($_SESSION['customer_id']) . '</td></tr>';
        } else {
            foreach ($cursor as $bill) {
                // Initialize dates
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
                        <td>' . htmlspecialchars($bill->meter_id) . '</td>
                        <td>' . htmlspecialchars($bill->units_consumed) . '</td>
                        <td>' . htmlspecialchars($bill->rate_per_unit) . '</td>
                        <td>' . htmlspecialchars($bill->total_amount) . '</td>
                        <td>' . $billDate . '</td>
                        <td>' . $dueDate . '</td>
                      </tr>';
            }
        }

        echo '</tbody>
                </table>';

        // Display thank you message if a payment was successful
        if (isset($_SESSION['recent_payment']) && $_SESSION['recent_payment'] === true) {
            echo '<div class="thank-you">
                    <p>Your payment has been processed successfully! Thank you for being a valued customer.</p>
                  </div>';
            unset($_SESSION['recent_payment']); // Reset the session variable
        }

        echo '</div>
        <footer>
            <p>&copy; ' . date('Y') . ' WattSaver Electric Company. All rights reserved.</p>
        </footer>
        </body>
        </html>';
    } catch (MongoDB\Driver\Exception\Exception $e) {
        error_log("MongoDB Fetch Error: " . $e->getMessage());
        echo "Error fetching data. Please try again later.";
    }
} else {
    // Show login form if not logged in
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Login to View Bills</title>
        <link rel="stylesheet" href="invoice.css">
    </head>
    <body>
        <form method="POST" action="">
        
            <label for="customer_id">Customer ID:</label>
            <input type="text" name="customer_id" required>
            <button type="submit">Bill</button>
        </form>
    </body>
    </html>';
}
?>

<!DOCTYPE html>
    <html lang="en">
    <head>
        <title>Login to View Bills</title>
        <link rel="stylesheet" href="invoice.css">
    </head>
    <body>
        <form method="POST" action="">
        
            <label for="customer_id">Customer ID:</label>
            <input type="text" name="customer_id" >
            <a href="payment.php">PAYMENT</a> 
        </form>
    </body>
    </html>