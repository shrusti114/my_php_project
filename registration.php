<!DOCTYPE html>
<html>
<head>
 <title>Registration Page</title>
     <link rel="stylesheet" href="registration.css">
		
	
</head>
<body>
    <div class="container">
        <h1>Registration</h1>
        <form id="registrationForm"  method="POST" action="Rsubmit_form.php">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="customer_id">Customer ID:</label>
                <input type="text" id="customer_id" name="customer_id" reduired>
            </div>
            <div class="form-group">
                <label for="meter_id">Meter ID:</label>
                <input type="text" id="meter_id" name="meter_id" required>
                <span id="meter-id-error" class="error-message"></span>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Register</button>
			<div class="form-group remember-me">
                <input type="checkbox" id="remember-me" name="remember-me">
                <label for="remember-me">Remember me</label>
            </div>
				
				<div class="links">
					<p>Already have an account? <a href="login.php">Login now</a></p>
					<center><p>Forgot your password? <a href="forgot.php">Reset Password</a></p></center>
							</div>
        </form>
    </div>
 <script>
        // Inline JavaScript

        // Sample set of existing meter IDs for validation
        /*const existingMeterIds = new Set(['1001', '1002', '1003']); // Example existing IDs

        document.addEventListener('DOMContentLoaded', function() {
            // Auto-generate a customer_id when the page loads
            const customerIdInput = document.getElementById('customer_id');
            customerIdInput.value = generateCustomerId();
        });

        document.getElementById('registrationForm').addEventListener('submit', function(event) {
            event.preventDefault(); // Prevent form submission

            const meterIdInput = document.getElementById('meter_id');
            const meterIdError = document.getElementById('meter-id-error');
            const meterId = meterIdInput.value.trim();

            if (existingMeterIds.has(meterId)) {
                meterIdError.textContent = 'Error: Meter ID already exists.';
                meterIdError.style.display = 'block';
            } else {
                meterIdError.style.display = 'none';
                existingMeterIds.add(meterId); // Add to set to simulate new entry

                // Get form data
                const formData = new FormData(document.getElementById('registrationForm'));
                const data = Object.fromEntries(formData);

                // Alert success
                alert('Registration successful!\n' + JSON.stringify(data, null, 2));

                // Clear form fields
                document.getElementById('registrationForm').reset();
                document.getElementById('customer_id').value = generateCustomerId();
            }
        });

        function generateCustomerId() {
            // Simple customer ID generation logic (e.g., random number)
            return Math.floor(Math.random() * 10000) + 1000;
        }
    </script>
</body>
</html>
