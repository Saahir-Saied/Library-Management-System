<?php
include 'db_connect.php';
include 'navbar.php';

// Initialize the book variable
$jm = null;
$jm_id = null;

if (isset($_GET['jm_id'])) {
    $jm_id = $_GET['jm_id'];

    // Fetch the book details from the database
    $jm_query = "SELECT * FROM jm WHERE jm_id = $jm_id";
    $jm_result = $conn->query($jm_query);
    
    if ($jm_result && $jm_result->num_rows > 0) {
        // Fetch book data
        $jm = $jm_result->fetch_assoc();
    } else {
        echo "<p class='error'>Journal/Magzine not found.</p>";
    }
}

if (isset($_POST['edit']) && $jm_id) {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $author = mysqli_real_escape_string($conn, $_POST['author']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $quantity = (int)$_POST['quantity'];

    // Update the book details
    $update_query = "UPDATE jm 
                     SET title = '$title', author = '$author', type='$type', category = '$category', quantity = $quantity 
                     WHERE jm_id = $jm_id";

    if ($conn->query($update_query) === TRUE) {
        echo "<p class='success'>Journal/Magazine updated successfully!</p>";
        header("Location: journals_magazines.php");  // Redirect after success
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
  <title>Edit</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Edit</h2>

  <?php if ($jm) { ?>
      <form method="POST">
        <input type="text" name="title" placeholder="Title" value="<?php echo htmlspecialchars($jm['title']); ?>" required><br>
        <input type="text" name="author" placeholder="Author" value="<?php echo htmlspecialchars($jm['author']); ?>" required><br>
        <input type="text" name="type" placeholder="Type" value="<?php echo htmlspecialchars($jm['type']); ?>"><br>
        <input type="text" name="category" placeholder="Category" value="<?php echo htmlspecialchars($jm['category']); ?>"><br>
        <input type="number" name="quantity" placeholder="Quantity" value="<?php echo htmlspecialchars($jm['quantity']); ?>" required><br>
        <button type="submit" name="edit">Save Changes</button>
      </form>
  <?php } else { ?>
      <p class="error">Item not found.</p>
  <?php } ?>
</body>
</html>
