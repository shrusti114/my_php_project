<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login Page</title>
    <link rel="stylesheet" href="login1.css">
</head>
<body>
    <div class="login-container">
        <h1>Login</h1>
        <form action="login_submit.php" method="POST"> <!-- Change to your processing file name -->
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="customer_id">Customer ID:</label>
                <input type="text" id="customer_id" name="customer_id" reduired>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
           
        </form>
        <div class="links">
	<p>Already have an account? <a href="registration.php">Registration now</a></p>
	<center><p>Forgot your password? <a href="forgot.php">Reset Password</a></p></center>
		</div>
    </div>
</body>
</html>
