<?php
include 'db_connect.php';
include 'navbar.php';  // Include the navbar

// Initialize book and book_id variables to avoid undefined errors
$jm = null;
$jm_id = null;

// Check if 'id' is passed in the URL
if (isset($_GET['jm_id'])) {
    $jm_id = $_GET['jm_id'];  // Get the ID from the URL

    // Fetch book details for confirmation
    $jm_query = "SELECT * FROM jm WHERE jm_id = $jm_id";
    $jm_result = $conn->query($jm_query);

    if ($jm_result && $jm_result->num_rows > 0) {
        // Fetch the book details
        $jm = $jm_result->fetch_assoc();
    } else {
        echo "<p class='error'>Item not found.</p>";
    }

    // Handle the deletion if the form is submitted
    if (isset($_POST['confirm_delete']) && $jm_id) {
        // Perform the DELETE query
        $delete_query = "DELETE FROM jm WHERE jm_id = $jm_id";
        if ($conn->query($delete_query) === TRUE) {
            // Redirect to the books list after deletion
            header("Location: journals_magazines.php");
            exit();
        } else {
            echo "<p class='error'>Error deleting item: " . $conn->error . "</p>";
        }
    }
} else {
    echo "<p class='error'>JM ID not found in the URL.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Journal/Magazine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Delete Item</h2>

        <?php if ($jm) { ?>
            <p>Are you sure you want to delete the item <strong><?php echo htmlspecialchars($jm['title']); ?></strong> by <strong><?php echo htmlspecialchars($jm['author']); ?></strong>?</p>
            <form method="POST">
                <button type="submit" name="confirm_delete">Yes, Delete Item</button>
                <a href="journals_magazines.php">Cancel</a>
            </form>
        <?php } ?>
    </div>
</body>
</html>
