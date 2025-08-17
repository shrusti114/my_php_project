<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>Payment Page</title>
    <link rel="stylesheet" href="payment.css"> <!-- Link to CSS -->
    <script>
        function handlePaymentSubmit(event) {
            // Prevent the default form submission
            event.preventDefault();

            // Redirect to the next page (e.g., payment confirmation page)
            window.location.href = "successfull.php"; // Change this to your desired page
        }
    </script>
   
</head>
<body>

    <div class="payment-container">
        <h1>Payment Details</h1>
        <form id="paymentFrom"  method="POST" action="payment_submit.php"> <!-- Correct onsubmit event -->
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="customer_id">Customer ID:</label>
            <input type="text" id="customer_id" name="customer_id" required>

            <label for="card_number">Card Number:</label>
            <input type="text" id="card_number" name="card_number" required>

            <label for="card_holder">Card Holder:</label>
            <input type="text" id="card_holder" name="card_holder" required>

            <label for="expiration_date">Expiration Date:</label>
            <input type="text" id="expiration_date" name="expiration_date" placeholder="MM/YY" required>

            <label for="cvv">CVV:</label>
            <input type="password" id="cvv" name="cvv" required> <!-- Changed to password -->

            <input type="submit" value="Submit Payment">
        </form>
    </div>

</body>
</html>
