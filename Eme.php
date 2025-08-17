<!DOCTYPE html>
<html lang="en">
<head>
    <title>Medicals Display</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
        }

        h2 {
            text-align: center;
        }

        .card-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card {
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin: 10px;
            width: 250px;
            text-align: center;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card h3 {
            font-size: 18px;
            margin: 10px 0;
        }

        .card p {
            color: #666;
        }

        .add-medicine {
            margin-bottom: 20px;
            text-align: center;
        }

        .add-medicine input {
            padding: 10px;
            margin: 5px;
            width: 200px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .add-medicine button {
            padding: 10px;
            background-color: #5cb85c;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .add-medicine button:hover {
            background-color: #4cae4c;
        }
    </style>
</head>
<body>

    <h2>Available Medicines</h2>

    <!-- Add Medicine Form -->
    <div class="add-medicine">
        <h3>Add New Medicine</h3>
        <form method="POST" action="">
            <input type="text" name="name" placeholder="Medicine Name" required><br>
            <input type="number" step="0.01" name="price" placeholder="Price" required><br>
            <input type="number" name="quantity" placeholder="Quantity" required><br>
            <input type="text" name="status" placeholder="Status" required><br>
            <button type="submit" name="addMedicine">Add Medicine</button>
        </form>
    </div>

    <!-- Medicine List -->
    <div class="card-container">
        <?php
        // MongoDB connection setup
        try {
            $manager = new MongoDB\Driver\Manager("mongodb://localhost:27017");

            // Insert new medicine if form is submitted
            if (isset($_POST['addMedicine'])) {
                $bulk = new MongoDB\Driver\BulkWrite;
                $bulk->insert([
                    'name' => $_POST['name'],
                    'price' => (float)$_POST['price'],
                    'quantity' => (int)$_POST['quantity'],
                    'status' => $_POST['status']
                ]);
                $manager->executeBulkWrite('medicalsDB.medicines', $bulk);

                echo "<p style='text-align:center;color:green;'>Medicine added successfully!</p>";
            }

            // Fetch all medicines from MongoDB
            $query = new MongoDB\Driver\Query([]);
            $cursor = $manager->executeQuery('medicalsDB.medicines', $query);

            // Display medicines
            foreach ($cursor as $document) {
                echo '<div class="card">';
                echo '<h3>' . $document->name . '</h3>';
                echo '<p>Price: $' . $document->price . '</p>';
                echo '<p>Quantity: ' . $document->quantity . '</p>';
                echo '<p>Status: ' . $document->status . '</p>';
                echo '</div>';
            }
        } catch (MongoDB\Driver\Exception\Exception $e) {
            echo "<p style='text-align:center;color:red;'>Error: " . $e->getMessage() . "</p>";
        }
        ?>
    </div>

</body>
</html>
