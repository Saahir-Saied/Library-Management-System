<?php
include 'db_connect.php';
include 'navbar.php';

if (isset($_POST['add_publisher'])) {
    // Get form values safely
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['contact_email']);
    $phone = mysqli_real_escape_string($conn, $_POST['contact_phone']);

    // Validate that name is not empty
    if (!empty($name)) {
        // Single INSERT for all fields
        $sql = "INSERT INTO publishers (name, contact_email, contact_phone) 
                VALUES ('$name', '$email', '$phone')";

        if ($conn->query($sql) === TRUE) {
            $success = "Publisher added successfully!";
        } else {
            $error = "Error: " . $conn->error;
        }
    } else {
        $error = "Publisher name cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Publisher</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h2>Add Publisher</h2>

    <?php
    if (isset($error)) echo "<p class='error'>$error</p>";
    if (isset($success)) echo "<p class='success'>$success</p>";
    ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Publisher Name" required><br>
        <input type="text" name="contact_email" placeholder="Publisher E-mail" required><br>
        <input type="text" name="contact_phone" placeholder="Publisher Phone Number" required><br>
        <button type="submit" name="add_publisher">Add Publisher</button>
    </form>
</body>
</html>
