<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background-color: #333;
            overflow: hidden;
        }
        
        .navbar a {
            float: left;
            display: block;
            color: white;
            text-align: center;
            padding: 16px 24px;
            text-decoration: none;
        }
        .navbar a:hover {
            background-color: #ddd;
            color: black;
        }
        .container {
            padding: 20px;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="admin_login.php">Admin Login</a>
        <a href="GenerateBill.php">GenerateBill</a>
        <a href="Aupdate.php">Update User</a>
        <a href="Asearch.php">Search User</a>
        <a href="Ainsert.php">Insert User</a>
        <a href="Adelete.php">Delete User</a>
        <a href="AdisplayBill.php">User  BillRecoder</a>
        <a href="displaypay.php"> User PaymentRecorder</a>
        <a href="Rdisplay.php">Registration Records</a>
        <a href="Ldisplay.php">Login Records</a>
        <a href="Report.php"> Report</a>
       
    </div>

    <div class="container">
        <h2>User Management</h2>

        <!-- Update User Section -->
        <div style="margin-top: 20px;">
            <h3>Update User</h3>
            <input type="text" id="updateUserId" placeholder="User ID" required>
            <input type="text" id="updateUsername" placeholder="New Username" required>
            <input type="email" id="updateEmail" placeholder="New Email" required>
            <button onclick="updateUser()">Update User</button>
        </div>

        <!-- Search User Section -->
        <div style="margin-top: 20px;">
            <h3>Search User</h3>
            <input type="text" id="searchUserId" placeholder="User ID" required>
            <button onclick="searchUser()">Search User</button>
        </div>

        <!-- Insert User Section -->
        <div style="margin-top: 20px;">
            <h3>Insert User</h3>
            <input type="text" id="insertUsername" placeholder="Username" required>
            <input type="email" id="insertEmail" placeholder="Email" required>
            <button onclick="insertUser()">Insert User</button>
        </div>

        <!-- Delete User Section -->
        <div style="margin-top: 20px;">
            <h3>Delete User</h3>
            <input type="text" id="deleteUserId" placeholder="User ID" required>
            <button onclick="deleteUser()">Delete User</button>
        </div>
    </div>

    <script>
        function updateUser() {
            const userId = document.getElementById('updateUserId').value;
            const username = document.getElementById('updateUsername').value;
            const email = document.getElementById('updateEmail').value;

            // Placeholder for backend update logic
            alert(`User with ID ${userId} updated to Username: ${username} and Email: ${email}.`);

            // Redirect to the update confirmation page
            window.location.href = 'Aupdate.php';
        }

        function searchUser() {
            const userId = document.getElementById('searchUserId').value;

            // Placeholder for backend search logic
            alert(`Searching for User with ID: ${userId}`);

            // Redirect to the search result page
            window.location.href = 'Asearch.php';
        }

        function insertUser() {
            const username = document.getElementById('insertUsername').value;
            const email = document.getElementById('insertEmail').value;

            // Placeholder for backend insertion logic
            alert(`Inserting User: ${username} with Email: ${email}`);

            // Redirect to the insert confirmation page
            window.location.href = 'Ainsert.php';
        }

        function deleteUser() {
            const userId = document.getElementById('deleteUserId').value;

            // Confirmation before deletion
            if (confirm(`Are you sure you want to delete the user with ID: ${userId}?`)) {
                // Placeholder for backend delete logic
                alert(`User with ID ${userId} has been deleted.`);

                // Redirect to a confirmation or result page after deletion
                window.location.href = 'delete-confirmation.html';
            } else {
                alert('Deletion cancelled.');
            }
        }
    </script>
</body>
</html>
