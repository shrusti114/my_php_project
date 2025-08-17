<?php
// MongoDB connection and search logic
$searchResults = ""; // Initialize an empty variable to hold the search results

try {
    // Connect to MongoDB
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $searchValue = filter_var($_POST['search_value'], FILTER_SANITIZE_STRING);

        // Create the query filter
        $filter = [
            '$or' => [
                ['customer_id' => $searchValue],
                ['email' => $searchValue]
            ]
        ];

        // Execute the query
        $query = new MongoDB\Driver\Query($filter);
        $cursor = $manager->executeQuery('admin_dashboard.recode', $query);

        // Check if results are fetched
        $resultsFound = false;
        $searchResults .= "<h2>Search Results:</h2>";

        // Display search results
        foreach ($cursor as $document) {
            $resultsFound = true; // Set to true if at least one document is found
            $searchResults .= "<div class='result'>";
            $searchResults .= "<p><strong>Username:</strong> " . $document->username . "</p>";
            $searchResults .= "<p><strong>Email:</strong> " . $document->email . "</p>";
            $searchResults .= "<p><strong>Customer ID:</strong> " . $document->customer_id . "</p>";
            $searchResults .= "<p><strong>Meter ID:</strong> " . $document->meter_id . "</p>";
            $searchResults .= "<p><strong>Units Consumed:</strong> " . $document->units_consumed . "</p>";
            $searchResults .= "<p><strong>Total Amount:</strong> $" . $document->total_amount . "</p>";
            $searchResults .= "</div><hr>";
        }

        // Handle case where no results are found
        if (!$resultsFound) {
            $searchResults .= "<p>No records found for the search term '$searchValue'.</p>";
        }
    }
} catch (MongoDB\Driver\Exception\Exception $e) {
    $searchResults = "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Customer Data</title>
    <link rel="stylesheet" href="Asearch.css">
</head>
<body>
    <div class="navbar">
        <a href="admin_login.php">Admin Login</a>
        <a href="GenerateBill.php">GenerateBill</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Adelete.php">Delete User</a>
        <a href="UIdata.php">Insert&Update Records</a>
        <a href="AdisplayBill.php">User BillRecorder</a>
        <a href="Displaypay.php">User PaymentRecorder</a>
        <a href="Rdisplay.php">Registration Records</a>
        <a href="Ldisplay.php">Login Records</a>
      
    </div>

    <h1>Search Customer Data</h1>
    <form method="POST" action="">
        <label for="search_value">Search by Customer ID or Email:</label>
        <input type="text" id="search_value" name="search_value" required class="medium-input"><br><br>
        <button type="submit">Search</button>
    </form>

    <!-- Display search results below the form -->
    <div id="search-results">
        <?php echo $searchResults; ?>
    </div>
</body>
</html>
