<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert or Update Customer Data</title>
    <link rel="stylesheet" href="Aupdate.css"> <!-- Include your CSS file -->
</head>
<body>
    <div class="navbar">
        <a href="admin_login.php">Admin Login</a>
        <a href="Ainsert.php">Insert Data</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Adelete.php">Delete User</a>
        <a href="Asearch.php">Search User</a>
        <a href="GenerateBill.php">GenerateBill</a>
        <a href="UIdata.php">Insert&Update Records</a>
        <a href="Rdisplay.php">Registration Records</a>
        <a href="Ldisplay.php">Login Records</a>
        <a href="Displaypay.php">Payment Recorder</a>
        <a href="AdisplayBill.php">Display Users</a>
    </div>

    <div style="margin-top: 60px;"> <!-- Adjust the margin to account for the navbar -->
        <?php
        // Check if the form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // MongoDB connection and data insertion/updating logic
            try {
                // Connect to MongoDB
                $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

                // Sample data for demonstration (Replace with actual form data)
                $customerData = [
                    'customer_id' => $_POST['customer_id'], // Fetch from form
                    'username' => $_POST['username'],       // Fetch from form
                    'email' => $_POST['email'],             // Fetch from form
                    'meter_id' => $_POST['meter_id'],       // Fetch from form
                    'units_consumed' => $_POST['units_consumed'], // Fetch from form
                    'rate_per_unit' => $_POST['rate_per_unit'],   // Fetch from form
                    'total_amount' => $_POST['total_amount']      // Fetch from form
                ];

                // Insert or update the data into MongoDB
                // Add your logic to insert/update data here. Assuming success for demo
                $isSuccess = true; // Change this based on your insert/update logic
                
                if ($isSuccess) {
                    // Print an alert and redirect to the success page
                    echo '<script type="text/javascript">
                            alert("Operation successful!"); 
                            window.location.href = "UIdata.php"; // Redirect to display page
                          </script>';
                }
            } catch (MongoDB\Driver\Exception\Exception $e) {
                echo "Error: ", $e->getMessage();
            }
        }
        ?>
        <h1>Update Records</h1>
        <!-- Your form for inserting/updating data -->
        <form method="post" action="">
            <label for="customer_id">Customer ID:</label>
            <input type="text" id="customer_id" name="customer_id" required><br><br>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br><br>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required><br><br>

            <label for="meter_id">Meter ID:</label>
            <input type="text" id="meter_id" name="meter_id" required><br><br>

            <label for="units_consumed">Units Consumed:</label>
            <input type="number" id="units_consumed" name="units_consumed" required><br><br>

            <label for="rate_per_unit">Rate per Unit:</label>
            <input type="number" id="rate_per_unit" name="rate_per_unit" required><br><br>

            <label for="total_amount">Total Amount:</label>
            <input type="number" id="total_amount" name="total_amount" required><br><br>

            <button type="submit">Update Records</button>
        </form>
    </div>
</body>
</html>
