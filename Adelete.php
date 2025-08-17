<?php
// MongoDB connection
$manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

if (isset($_GET['delete_id'])) {
    try {
        // Create a BulkWrite object for deletion
        $bulk = new MongoDB\Driver\BulkWrite;

        // Convert the passed delete_id to a MongoDB ObjectId and prepare the deletion filter
        $id = new MongoDB\BSON\ObjectId($_GET['delete_id']);
        $bulk->delete(['_id' => $id]);

        // Execute the deletion
        $result = $manager->executeBulkWrite('admin_dashboard.recode', $bulk);

        // Provide feedback after deletion
        if ($result->getDeletedCount() > 0) {
            echo "<script>alert('Record deleted successfully.');</script>";
        } else {
            echo "<script>alert('Error: Failed to delete record.');</script>";
        }

        // After deletion, remove the delete_id parameter to prevent resubmission
        echo "<script>window.location.href = '".$_SERVER['PHP_SELF']."';</script>";
        exit();
    } catch (MongoDB\Driver\Exception\Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}

try {
    // Query to fetch all customer records
    $query = new MongoDB\Driver\Query([]);
    $cursor = $manager->executeQuery('admin_dashboard.recode', $query);
    $customers = $cursor->toArray();

} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<div class="navbar">
        <a href="admin_login.php">Admin Login</a>
        <a href="GenerateBill.php">GenerateBill</a>
        <a href="Ainsert.php">Insert User</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Asearch.php">Search User</a>
        <a href="UIdata.php">Insert&Update Records</a>
        <a href="AdisplayBill.php">User  BillRecoder</a>
        <a href="Rdisplay.php">Registration Records</a>
        <a href="Ldisplay.php">Login Records</a>
        <a href="Displaypay.php">Payment Recorder</a>
        
        <a href="Displaypay.php"> User PaymentRecorder</a>
    </div>
    <title>Admin - Customer Records</title>
    <link rel="stylesheet" href="Adelete.css">
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        a.delete-btn {
            color: red;
            text-decoration: none;
        }
    </style>
    <script>
        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this record?")) {
                window.location.href = "?delete_id=" + id;
            }
        }
    </script>
</head>
<body>
    <h1>Customer Records</h1>
    <table>
        <tr>
            <th>Customer ID</th>
            <th>Meter ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Units Consumed</th>
            <th>Total Amount</th>
            <th>Action</th>
        </tr>

        <?php if (!empty($customers)) : ?>
            <?php foreach ($customers as $document) : ?>
                <tr>
                    <td><?= $document->customer_id ?></td>
                    <td><?= $document->meter_id ?></td>
                    <td><?= $document->username ?></td>
                    <td><?= $document->email ?></td>
                    <td><?= $document->units_consumed ?></td>
                    <td><?= $document->total_amount ?></td>
                    <td>
                        <a href="javascript:void(0);" class="delete-btn" onclick="confirmDelete('<?= $document->_id ?>');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else : ?>
            <tr>
                <td colspan="7">No records found.</td>
            </tr>
        <?php endif; ?>
    </table>
</body>
</html>
