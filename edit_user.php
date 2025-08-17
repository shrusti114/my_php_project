<?php
if (isset($_SESSION['admin_username'])) {
    $id = $_GET['id'];
    $filter = ['_id' => new MongoDB\BSON\ObjectID($id)];
    $options = [];
    $query = new MongoDB\Driver\Query($filter, $options);
    $cursor = $manager->executeQuery(DB_NAME . '.users', $query);

    $user = $cursor->toArray()[0];

    if (isset($_POST['edit'])) {
        $name = $_POST['name'];
        $email = $_POST['email'];
        $password = $_POST['password'];

        $update_filter = ['_id' => new MongoDB\BSON\ObjectID($id)];
        $update_options = ['$set' => [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_BCRYPT)
        ]];
        $update_query = new MongoDB\Driver\Update($update_filter, $update_options);
        $manager->executeUpdate(DB_NAME . '.users', $update_query);

        header("Location: user_management.php");
        exit;
    }

    echo "<h2>Edit User</h2>";
    echo "<form method='post'>";
    echo "<label for='name'>Name:</label>";
    echo "<input type='text' id='name' name='name' value='" . $user->name . "'>";
    echo "<br>";
    echo "<label for='email'>Email:</label>";
    echo "<input type='email' id='email' name='email' value='" . $user->email . "'>";
    echo "<br>";
    echo "<label for='password'>Password:</label>";
    echo "<input type='password' id='password' name='password'>";
    echo "<br>";
    echo "<input type='submit' name='edit' value='Edit User'>";
    echo "</form>";
} else {
    header("Location: admin_login.php");
    exit;
}
?>