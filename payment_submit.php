<?php
// MongoDB connection
try {
    // Connect to MongoDB
    $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Collect form data
        $username = $_POST['username'];
        $customer_id = $_POST['customer_id'];
        $card_number = $_POST['card_number'];
        $card_holder = $_POST['card_holder'];
        $expiration_date = $_POST['expiration_date'];
        $cvv = $_POST['cvv'];
        // Prepare the document to insert
        $bulk = new MongoDB\Driver\BulkWrite;
        $document = [
            'username' => $username,
            'customer_id' => $customer_id,
            'card_number' => $card_number,
            'card_holder' => $card_holder,
            'expiration_date' => $expiration_date,
            'cvv' => $cvv, // Hash the password
            'submitted_at' => new MongoDB\BSON\UTCDateTime()
        ];

        // Insert the document into the collection
        $bulk->insert($document);
        $result = $manager->executeBulkWrite('yourDatabase.myCollection', $bulk);

        // Redirect to payment page upon success
        header("Location: successfull.php");
        exit();
    }
} catch (MongoDB\Driver\Exception\Exception $e) {
    echo "Error: ", $e->getMessage();
}
?>
