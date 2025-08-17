<?php
// MongoDB connection
try {
    // Connect to MongoDB
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Collect form data
        $username = $_POST['username'];
        $password = $_POST['password'];
        $customer_id=$_POST['customer_id'];

        // Prepare the document to insert
        $bulk = new MongoDB\Driver\BulkWrite;
        $document = [
            'username' => $username,
            'password' => password_hash($password, PASSWORD_BCRYPT), // Hash the password
             'customer_id'=> $customer_id,
            'submitted_at' => new MongoDB\BSON\UTCDateTime()
        ];

        // Insert the document into the collection
        $bulk->insert($document);
        $result = $manager->executeBulkWrite('yourDatabase.yourCollection', $bulk);

        // Redirect to payment page upon success
        header("Location: Ubills1.php?password=$password");
        exit();
    }
} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "Error: ", $e->getMessage();
}
?>
