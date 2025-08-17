<?php
// MongoDB connection
try {
    // Connect to MongoDB
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

    // Fetch all records from the payments collection
    $query = new MongoDB\Driver\Query([]);
    $rows = $manager->executeQuery('yourDatabase.myCollection', $query); // Change to your database and collection

} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "Error: ", $e->getMessage();
    exit(); // Exit if there's an error
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="displaypay.css"> <!-- Include your CSS file for styling -->
    <title>Display Payment Records</title>
</head>
<body>
<div class="navbar">
        <a href="admin_login.php">Admin Login</a>
        <a href="Ainsert.php">Insert Data</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Adelete.php">Delete User</a>
        <a href="Asearch.php">Search User</a>
        <a href="GenerateBill.php">GenerateBill</a>
        <a href="Ainsert.php">Insert Data</a>
        <a href="Aupdate.php">Update User</a>
        <a href="UIdata.php">Insert&Update Records</a>
        <a href="Adisplay.php">Display Users</a>
    </div>

    <h1>Payment Records</h1>

    <table border="1">
        <thead>
            <tr>
                <th>Username</th>
                <th>Customer ID</th>
                <th>Card Holder</th>
                <th>Card Number</th>
                <th>Expiration Date</th>
                <th>Submitted At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $row) {
                // Extracting the submission date from MongoDB UTCDateTime
                $submittedAt = $row->submitted_at->toDateTime()->format('Y-m-d H:i:s'); // Format date and time
            ?>
                <tr>
                    <td><?php echo htmlspecialchars($row->username); ?></td>
                    <td><?php echo htmlspecialchars($row->customer_id); ?></td>
                    <td><?php echo htmlspecialchars($row->card_holder); ?></td>
                    <td><?php echo htmlspecialchars($row->card_number); ?></td>
                    <td><?php echo htmlspecialchars($row->expiration_date); ?></td>
                    <td><?php echo $submittedAt; ?></td> <!-- Display submitted date and time -->
                </tr>
            <?php } ?>
        </tbody>
    </table>
</body>
</html>
