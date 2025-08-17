<?php
// MongoDB connection
try {
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

    // Create a query to fetch all documents from the collection
    $query = new MongoDB\Driver\Query([]);

    // Execute the query against the collection
    $cursor = $manager->executeQuery('yourDatabase.yourCollection', $query);

    // Fetch the results into an array
    $loginData = $cursor->toArray();

} catch (MongoDB\Driver\Exception\Exception $e) {
    error_log("Error: " . $e->getMessage()); // Log error instead of displaying it
    $loginData = []; // Default to an empty array
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>User Login Data</title>
    <link rel="stylesheet" href="Ldisplay.css">
      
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
<h2 style="text-align:center;">User Login Data</h2>

<table>
    <thead>
        <tr>
            <th>Username</th>
            <th>Customer ID</th>
            <th>Meter ID</th>
            <th>Password (Hashed)</th>
            <th>Date of Registration</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($loginData)): ?>
            <?php foreach ($loginData as $user): ?>
                <tr>
                    <td><?php echo htmlspecialchars($user->username ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($user->customer_id ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($user->meter_id ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($user->password ?? 'N/A'); ?></td>
                    <td>
                        <?php
                        // Check if 'submitted_at' exists and is an instance of MongoDB\BSON\UTCDateTime
                        if (isset($user->submitted_at) && $user->submitted_at instanceof MongoDB\BSON\UTCDateTime) {
                            echo $user->submitted_at->toDateTime()->format('Y-m-d H:i:s');
                        } else {
                            echo 'N/A'; // Default value if 'submitted_at' is not present
                        }
                        ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" style="text-align:center;">No user login data found.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
