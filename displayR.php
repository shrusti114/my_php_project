<?php
// MongoDB connection and fetch logic
try {
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

    // Fetch all records from the collection
    $query = new MongoDB\Driver\Query([]);
    $rows = $manager->executeQuery('admin_dashboard.recode', $query);

} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "Error: ", $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="com.css">
    <title>Display Customer Records</title>
</head>
<body>
    <h1>Customer Records</h1>

    <table border="1">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Customer ID</th>
                <th>Meter ID</th>
                <th>Units</th>
                <th>Rate</th>
                <th>Total</th>
                <th>Date</th> <!-- Added Date column -->
                <th>Time</th> <!-- Added Time column -->
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) {
                // Extracting date and time from the MongoDB UTCDateTime
                $dateTime = $row->submitted_at->toDateTime();
                $date = $dateTime->format('Y-m-d'); // Extract Date
                $time = $dateTime->format('H:i:s'); // Extract Time
            ?>
                <tr>
                    <td><?php echo $row->username; ?></td>
                    <td><?php echo $row->email; ?></td>
                    <td><?php echo $row->customer_id; ?></td>
                    <td><?php echo $row->meter_id; ?></td>
                    <td><?php echo $row->units_consumed; ?></td>
                    <td><?php echo $row->rate_per_unit; ?></td>
                    <td><?php echo $row->total_amount; ?></td>
                    <td><?php echo $date; ?></td> <!-- Display Date -->
                    <td><?php echo $time; ?></td> <!-- Display Time -->
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
