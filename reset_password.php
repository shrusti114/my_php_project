<?php
// Include the MongoDB library
require 'vendor/autoload.php'; // If you installed via Composer

// Replace with your MongoDB connection string
$mongoClient = new MongoDB\Client("mongodb://localhost:27017"); // Adjust the host and port as needed

// Select the database and collection
$db = $mongoClient->selectDatabase('your_database_name'); // Replace with your database name
$collection = $db->selectCollection('your_collection_name'); // Replace with your collection name

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['newPassword'];
    $username = $_POST['username']; // Assume you have a username field in your form

    // Hash the new password before storing it
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Update the user's password in the database
    $result = $collection->updateOne(
        ['username' => $username], // Replace this with your unique identifier
        ['$set' => ['password' => $hashedPassword]]
    );

    if ($result->getModifiedCount() > 0) {
        echo "Password reset successfully!";
    } else {
        echo "Failed to reset password. User not found or password is the same.";
    }
}
?>
