<?php
// Configuration
define('MONGODB_URI', 'mongodb://admin:password123@localhost:27017/electricity_billing_system');
define('DB_COLLECTION', 'records');

// MongoDB connection
function connectToMongoDB() {
    try {
        $manager = new MongoDB\Driver\Manager(MONGODB_URI);
        return $manager;
    } catch (MongoDB\Driver\Exception\Exception $e) {
        echo "Error connecting to MongoDB: ", $e->getMessage();
        exit();
    }
}

// Insert record into MongoDB collection
function insertRecordIntoMongoDB($manager, $record) {
    try {
        $bulkWrite = new MongoDB\Driver\BulkWrite;
        $bulkWrite->insert($record);
        $result = $manager->executeBulkWrite('electricity_billing_system.records', $bulkWrite);
        return $result;
    } catch (MongoDB\Driver\Exception\Exception $e) {
        echo "Error inserting data: " . $e->getMessage();
        exit();
    }
}

// Validate input data
function validateInputData($data) {
    // Validate username
    if (empty($data['username']) || strlen($data['username']) < 3) {
        throw new Exception("Invalid username");
    }

    // Validate customer ID
    if (empty($data['customer_id']) || strlen($data['customer_id']) < 3) {
        throw new Exception("Invalid customer ID");
    }

    // Validate meter ID
    

    // Validate email
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email");
    }

    
    // Validate unit consumed
    if (empty($data['unitConsumed']) || !is_numeric($data['unitConsumed'])) {
        throw new Exception("Invalid unit consumed");
    }

    // Validate rate per unit
    if (empty($data['rateperunit']) || !is_numeric($data['rateperunit'])) {
        throw new Exception("Invalid rate per unit");
    }

    // Validate total amount
    if (empty($data['totalamount']) || !is_numeric($data['totalamount'])) {
        throw new Exception("Invalid total amount");
    }
}

// Main script
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
    $customer_id = filter_var($_POST['customer_id'], FILTER_SANITIZE_STRING);
    $meter_id = filter_var($_POST['meter_id'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);
    $unitConsumed = filter_var($_POST['unitConsumed'], FILTER_SANITIZE_NUMBER_INT);
    $rateperunit = filter_var($_POST['rateperunit'], FILTER_SANITIZE_NUMBER_FLOAT);
    $totalamount = filter_var($_POST['totalamount'], FILTER_SANITIZE_NUMBER_FLOAT);

    $data = array(
        'username' => $username,
        'customer_id' => $customer_id,
        'meter_id' => $meter_id,
        'email' => $email,
        'password' => $password,
        'unitConsumed' => $unitConsumed,
        'rateperunit' => $rateperunit,
        'totalamount' => $totalamount
    );

    try {
        validateInputData($data);
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
        exit();
    }

    $record = array(
        'username' => $username,
        'customer_id' => $customer_id,
        'meter_id' => $meter_id,
        'email' => $email,
        'password' => $password,
        'unitConsumed' => $unitConsumed,
        'rateperunit' => $rateperunit,
        'totalamount' => $totalamount
    );

    $manager = connectToMongoDB();
    $result = insertRecordIntoMongoDB($manager, $record);

    if ($result->getInsertedCount() > 0) {
        echo "Record inserted successfully.";
    } else {
        echo "Error inserting record into database.";
    }
}
?>