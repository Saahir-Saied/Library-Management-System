<?php
include 'db_connect.php';
include 'navbar.php';  // Include the navbar

// Initialize book and book_id variables to avoid undefined errors
$book = null;
$book_id = null;

// Check if 'id' is passed in the URL
if (isset($_GET['book_id'])) {
    $book_id = $_GET['book_id'];  // Get the ID from the URL

    // Fetch book details for confirmation
    $book_query = "SELECT * FROM books WHERE book_id = $book_id";
    $book_result = $conn->query($book_query);

    if ($book_result && $book_result->num_rows > 0) {
        // Fetch the book details
        $book = $book_result->fetch_assoc();
    } else {
        echo "<p class='error'>Book not found.</p>";
    }

    // Handle the deletion if the form is submitted
    if (isset($_POST['confirm_delete']) && $book_id) {
        // Perform the DELETE query
        $delete_query = "DELETE FROM books WHERE book_id = $book_id";
        if ($conn->query($delete_query) === TRUE) {
            // Redirect to the books list after deletion
            header("Location: view_books.php");
            exit();
        } else {
            echo "<p class='error'>Error deleting book: " . $conn->error . "</p>";
        }
    }
} else {
    echo "<p class='error'>Book ID not found in the URL.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Delete Book</h2>

        <?php if ($book) { ?>
            <p>Are you sure you want to delete the book <strong><?php echo htmlspecialchars($book['title']); ?></strong> by <strong><?php echo htmlspecialchars($book['author']); ?></strong>?</p>
            <form method="POST">
                <button type="submit" name="confirm_delete">Yes, Delete Book</button>
                <a href="books.php">Cancel</a>
            </form>
        <?php } ?>
    </div>
</body>
</html>
