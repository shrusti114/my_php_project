<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="GenerateBill.css">
    <title>Generate Bill</title>
    <div class="navbar">
        <a href="admin_login.php">Admin Login</a>
        <a href="Ainsert.php">Insert Data</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Adelete.php">Delete User</a>
        <a href="Asearch.php">Search User</a>
        <a href="UIdata.php">Insert&Update Records</a>
        <a href="Rdisplay.php">Registration Records</a>
        <a href="Ldisplay.php">Login Records</a>
        <a href="Displaypay.php">Payment Recorder</a>
        <a href="AdisplayBill.php">Display Users</a>
    </div>
    <script>
        // Function to calculate total amount
        function calculateTotal() {
            var unitsConsumed = parseFloat(document.getElementById("units").value) || 0;
            var ratePerUnit = parseFloat(document.getElementById("rate").value) || 0;
            var totalAmount = unitsConsumed * ratePerUnit;

            document.getElementById("total").value = totalAmount.toFixed(2); // Update total
        }

        // Function to populate today's date and calculate the due date
        function populateDates() {
            var today = new Date();
            var dd = String(today.getDate()).padStart(2, '0');
            var mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
            var yyyy = today.getFullYear();
            var todayDate = yyyy + '-' + mm + '-' + dd;

            // Set the bill date as today
            document.getElementById("bill_date").value = todayDate;

            // Calculate due date (15 days from today)
            var dueDate = new Date(today);
            dueDate.setDate(today.getDate() + 15); // Adding 15 days for the due date
            var due_dd = String(dueDate.getDate()).padStart(2, '0');
            var due_mm = String(dueDate.getMonth() + 1).padStart(2, '0');
            var due_yyyy = dueDate.getFullYear();
            var dueDateString = due_yyyy + '-' + due_mm + '-' + due_dd;

            // Set the due date
            document.getElementById("due_date").value = dueDateString;
        }

        // Function to validate form input
        function validateForm() {
            var username = document.getElementById("username").value;
            var customerId = document.getElementById("customer_id").value;
            var meterId = document.getElementById("meter_id").value;
            var unitsConsumed = document.getElementById("units").value;
            var ratePerUnit = document.getElementById("rate").value;

            // Check if any fields are empty
            if (username === "" || customerId === "" || meterId === "" || unitsConsumed === "" || ratePerUnit === "") {
                alert("All fields must be filled out.");
                return false;
            }

            // Validate total amount
            var totalAmount = parseFloat(document.getElementById("total").value);
            if (totalAmount > 0) {
                // Show alert and allow form submission
                alert("Total Amount: $" + totalAmount + "\nProceeding to submit the form.");
                return true; // Allow form submission
            } else {
                alert("Please ensure Units Consumed and Rate Per Unit are greater than 0.");
            }

            return false; // Prevent form submission for invalid data
        }
    </script>
</head>

<body onload="populateDates();">

    <div class="generate-bill-container">
        <h1>Generate Bill</h1>
        <form id="GenerateBill" onsubmit="return validateForm();" method="POST" action="generate_bill.php">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="customer_id">Customer ID:</label>
            <input type="text" id="customer_id" name="customer_id" required>

            <label for="meter_id">Meter ID:</label>
            <input type="text" id="meter_id" name="meter_id" required>

            <label for="units">Units Consumed:</label>
            <input type="number" id="units" name="units" oninput="calculateTotal();" required>

            <label for="rate">Rate Per Unit:</label>
            <input type="number" id="rate" name="rate" oninput="calculateTotal();" required>

            <label for="total">Total Amount:</label>
            <input type="text" id="total" name="total" readonly>

            <label for="bill_date">Bill Date:</label>
            <input type="date" id="bill_date" name="bill_date" readonly>

            <label for="due_date">Due Date:</label>
            <input type="date" id="due_date" name="due_date" readonly>

            <input type="submit" value="Generate Bill">
        </form>
    </div>

</body>
</html>
