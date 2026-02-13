<?php
include 'db_connect.php';
include 'navbar.php';

// Initialize the book variable
$book = null;
$book_id = null;

if (isset($_GET['book_id'])) {
    $book_id = $_GET['book_id'];

    // Fetch the book details from the database
    $book_query = "SELECT * FROM books WHERE book_id = $book_id";
    $book_result = $conn->query($book_query);
    
    if ($book_result && $book_result->num_rows > 0) {
        // Fetch book data
        $book = $book_result->fetch_assoc();
    } else {
        echo "<p class='error'>Book not found.</p>";
    }
}

if (isset($_POST['edit']) && $book_id) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $quantity = (int)$_POST['quantity'];

    // Update the book details
    $update_query = "UPDATE books 
                     SET title = '$title', author = '$author', category = '$category', quantity = $quantity 
                     WHERE book_id = $book_id";

    if ($conn->query($update_query) === TRUE) {
        echo "<p class='success'>Book updated successfully!</p>";
        header("Location: books.php");  // Redirect after success
        exit();
    } else {
        echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Edit Book</h2>

  <?php if ($book) { ?>
      <form method="POST">
        <input type="text" name="title" placeholder="Title" value="<?php echo htmlspecialchars($book['title']); ?>" required><br>
        <input type="text" name="author" placeholder="Author" value="<?php echo htmlspecialchars($book['author']); ?>" required><br>
        <input type="text" name="category" placeholder="Category" value="<?php echo htmlspecialchars($book['category']); ?>"><br>
        <input type="number" name="quantity" placeholder="Quantity" value="<?php echo htmlspecialchars($book['quantity']); ?>" required><br>
        <button type="submit" name="edit">Save Changes</button>
      </form>
  <?php } else { ?>
      <p class="error">Book not found.</p>
  <?php } ?>
</body>
</html>
