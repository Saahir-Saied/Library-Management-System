<?php include "db_connect.php"?>
<?php include "navbar.php"?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Journal/Magazine</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Add Journal/Magazine</h2>

  <?php
  // Fetch all publishers for dropdown
  $publisher_query = "SELECT publisher_id, name FROM publishers";
  $publisher_result = mysqli_query($conn, $publisher_query);
  ?>

  <form method="POST">
    <input type="text" name="title" placeholder="Title" required><br>
    <input type="text" name="author" placeholder="Author" required><br>
    <input type="text" name="category" placeholder="Category"><br>
    <input type="text" name="type" placeholder="Type"><br>

    <label>Publisher:</label>
    <select name="publisher_id">
      <option value="">Select Publisher</option>
      <?php
      while($row = mysqli_fetch_assoc($publisher_result)) {
          echo "<option value='" . $row['publisher_id'] . "'>" . $row['name'] . "</option>";
      }
      ?>
    </select><br>

    <input type="number" name="quantity" placeholder="Total Quantity" required><br>
    <label>Available:</label>
    <select name="available">
      <option value="1">Yes</option>
      <option value="0">No</option>
    </select><br><br>

    <button type="submit" name="add">Add Item</button>
  </form>

  <?php
  if (isset($_POST['add'])) {
      $title = mysqli_real_escape_string($conn, $_POST['title']);
      $author = mysqli_real_escape_string($conn, $_POST['author']);
      $type = mysqli_real_escape_string($conn, $_POST['type']);
      $category = mysqli_real_escape_string($conn, $_POST['category']);
      $publisher_id = $_POST['publisher_id'] ?: 'NULL'; // NULL if no selection
      $quantity = (int)$_POST['quantity'];
      $available = (int)$_POST['available'];

      $sql = "INSERT INTO jm (title, author, type, category, quantity, available, publisher_id)
              VALUES ('$title', '$author', 'type', '$category', $quantity, $available, $publisher_id)";

      if ($conn->query($sql) === TRUE) {
          echo "<p class='success'>Journal/Magazine added successfully!</p>";
      } else {
          echo "<p class='error'>Error: " . $conn->error . "</p>";
      }
  }
  ?>
</body>
</html>