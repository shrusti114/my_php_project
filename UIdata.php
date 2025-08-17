<!DOCTYPE html>
<html lang="en">
<head>
    <title>Display Customer Records</title>
    <link rel="stylesheet" href="UIdata.css">
</head>
<body>
    <div class="navbar">
        <a href="admin_login.php">Admin Login</a>
        <a href="GenerateBill.php">GenerateBill</a>
        <a href="Ainsert.php">Insert Data</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Adelete.php">Delete User</a>
        <a href="Asearch.php">Search User</a>
    </div>

    <!-- Add a top margin to the content below the navbar to prevent it from being hidden -->
    <div style="margin-top: 60px;"> <!-- Adjust the value based on navbar height -->
        <!-- MongoDB connection and fetch logic here -->
        <?php
        // MongoDB connection and fetch logic here
        try {
            // Connect to MongoDB
            $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

            // Create a query to fetch all records
            $query = new MongoDB\Driver\Query([]);
            $cursor = $manager->executeQuery('admin_dashboard.recode', $query);

            echo "<h1>Customer Records</h1>";
            echo "<table border='1'>
                <tr>
                    <th>Customer ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Meter ID</th>
                    <th>Units Consumed</th>
                    <th>Rate per Unit</th>
                    <th>Total Amount</th>
                </tr>";

            // Display each document (record)
            foreach ($cursor as $document) {
                echo "<tr>";
                echo "<td>" . $document->customer_id . "</td>";
                echo "<td>" . $document->username . "</td>";
                echo "<td>" . $document->email . "</td>";
                echo "<td>" . $document->meter_id . "</td>";
                echo "<td>" . $document->units_consumed . "</td>";
                echo "<td>" . $document->rate_per_unit . "</td>";
                echo "<td>" . $document->total_amount . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } catch (MongoDB\Driver\Exception\Exception $e) {
            echo "Error: ", $e->getMessage();
        }
        ?>
    </div>
</body>
</html>
