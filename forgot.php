<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="forgot.css"> 
    <title>Reset Password</title>
    
</head>
<body>
    <div class="container">
        <h1>Reset Password</h1>
        <form id="resetPasswordForm" method="POST" action="reset_password.php">
            <label for="newPassword">New Password:</label>
            <input type="password" id="newPassword" name="newPassword" required>
            
            <label for="confirmPassword">Confirm Password:</label>
            <input type="password" id="confirmPassword" name="confirmPassword" required>
            
            <button type="submit">Reset Password</button>
			
			<div class="form-group remember-me">
                <input type="checkbox" id="remember-me" name="remember-me">
                <label for="remember-me">Remember me</label>
            </div>
				
				<div class="links">
					<p>Already have an account? <a href="login.php">Login now</a></p>
					<center><p>bacK billing back <a href="Ubills1.php">Billing</a></p>
					
							</div>
        
        </form>
    </div>
    <script>
        document.getElementById('resetPasswordForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent the form from submitting the default way

            // Get the password values
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;

            // Check if the passwords match
            if (newPassword === confirmPassword) {
                alert('Password has been reset successfully!');
            } else {
                alert('Passwords do not match. Please try again.');
            }
        });
    </script>
</body>
</html>
