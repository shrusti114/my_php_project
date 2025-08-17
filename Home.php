<!DOCTYPE html>
<html lang="en">
<head>
    <title>Home Page</title>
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
            width: 100%;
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
        .slider {
            position: relative;
            max-width: 100%;
            height: 700px;
            margin: auto;
            overflow: hidden;
        }
        .slides {
            display: none;
            width: 100%;
        }
        .description {
            text-align: center;
            margin: 20px 0;
        }
        .footer {
            background-color: #333;
            color: white;
            text-align: center;
            padding: 10px 0;
            position: relative;
            bottom: 0;
            width: 100%;
        }
        .modal {
            display: none;
            position: fixed;
            z-index: 1;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.4);
            padding-top: 60px;
        }
        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
        }
        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
        }
        .close:hover,
        .close:focus {
            color: red;
            text-decoration: none;
            cursor: pointer;
        }
        button {
            padding: 10px 20px;
            margin: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
        /* New CSS for additional sections */
        .services {
            display: flex;
            justify-content: space-around;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .service {
            background-color: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            width: 30%;
            text-align: center;
        }
        .service h3 {
            margin-top: 0;
        }
        /* Responsive design */
        @media (max-width: 768px) {
            .services {
                flex-direction: column;
                align-items: center;
            }
            .service {
                width: 80%;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>

    <div class="navbar">
        <a href="registration.php">Registration</a>
        <a href="login.php">Login</a>
        <a href="about.php">About</a>
    </div>

    <div class="description">
        <h1>Welcome to Our Service</h1>
        <h3>Making Your Electricity Payments Effortless, Just One Click Away!</h3>
    </div>

    <div style="text-align: center; margin-top: 20px;">
        <button onclick="openModal('adminModal')">Admin</button>
        <button onclick="openModal('displayModal')">Display</button>
        <button onclick="openModal('feedbackModal')">Feedback</button>
    </div>

    <div class="slider">
        <img class="slides" src="love.jpeg" style="width:100%; height: auto;">
        <img class="slides" src="love2.jpeg" style="width:100%; height: auto;">
        <img class="slides" src="love3.jpeg" style="width:100%; height: auto;">
    </div>

    <!-- Admin Modal -->
    <div id="adminModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('adminModal')">&times;</span>
            <h2>Admin Options</h2>
            <p>Choose one of the options below:</p>
            <button onclick="goToPage('adminR.php')">Go to Admin Redstration</button>
            <button onclick="goToPage('admin_login.php')">Go to Admin Login</button>
        </div>
    </div>

    <!-- Display Modal -->
    <div id="displayModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('displayModal')">&times;</span>
            <h2>Display Options</h2>
            <button onclick="goToPage('DISPLAY.php')">Go to Admin Dashboard</button>
            
        </div>
    </div>

          
          
    <!-- Feedback Modal -->
    <div id="feedbackModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('feedbackModal')">&times;</span>
            <h2>Feedback</h2>
            <p>We value your feedback. Please share your thoughts!</p>
            <textarea rows="4" cols="50" placeholder="Type your feedback here..."></textarea><br>
            <button onclick="submitFeedback()">Submit Feedback</button>
        </div>
    </div>

    <!-- Services Section -->
    <div class="services">
        <div class="service">
            <h3>Easy Payments</h3>
            <p>Pay your electricity bills effortlessly online without any hassle.</p>
        </div>
        <div class="service">
            <h3>Secure Transactions</h3>
            <p>Our platform ensures that your transactions are safe and secure.</p>
        </div>
        <div class="service">
            <h3>24/7 Support</h3>
            <p>We're here to help you anytime you need assistance with your payments.</p>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2024 Your Company. All rights reserved.</p>
    </div>

    <script>
        let slideIndex = 0;
        showSlides();

        function showSlides() {
            let slides = document.getElementsByClassName("slides");
            for (let i = 0; i < slides.length; i++) {
                slides[i].style.display = "none";  
            }
            slideIndex++;
            if (slideIndex > slides.length) {slideIndex = 1}    
            slides[slideIndex - 1].style.display = "block";  
            setTimeout(showSlides, 3000); // Change image every 3 seconds
        }

        function openModal(modalId) {
            document.getElementById(modalId).style.display = "block";
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = "none";
        }

        function goToPage(page) {
            window.location.href = page; // Redirect to the specified page
        }

        function submitFeedback() {
            alert("Thank you for your feedback!"); // Placeholder for feedback submission logic
            closeModal('feedbackModal'); // Close the modal after submission
        }

        function updateUser() {
            const userId = document.getElementById('updateUserId').value;
            const username = document.getElementById('updateUsername').value;
            const email = document.getElementById('updateEmail').value;

            // Placeholder for backend update logic
            alert("User with ID " + userId + " updated to Username: " + username + " and Email: " + email + ".");
            
            // Redirect to the update confirmation page
            window.location.href = 'update-confirmation.html';
        }

        function searchUser() {
            const userId = document.getElementById('searchUserId').value;

            // Placeholder for backend search logic
            alert("Searching for User with ID: " + userId);
            
            // Redirect to the search result page
            window.location.href = 'search-results.html';
        }

        function insertUser() {
            const username = document.getElementById('insertUsername').value;
            const email = document.getElementById('insertEmail').value;

            // Placeholder for backend insertion logic
            alert("Inserting User: " + username + " with Email: " + email);
            
            // Redirect to the insert confirmation page
            window.location.href = 'insert-confirmation.html';
        }
    </script>
</body>
</html>
