<?php include 'db_connect.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Return Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Return Book</h2>

  <form method="POST">
    <label for="issue_id">Select Issued Book:</label><br>
    <select name="issue_id" required>
      <option value="">Select Issued Record</option>
      <?php
      // Fetch issued records that have not yet been returned
      $issued = $conn->query("
        SELECT ir.issue_id, b.title, m.name 
        FROM issue_records ir
        JOIN books b ON ir.book_id = b.book_id
        JOIN members m ON ir.member_id = m.member_id
        WHERE ir.return_date IS NULL
      ");

      if ($issued && $issued->num_rows > 0) {
        while ($row = $issued->fetch_assoc()) {
          echo "<option value='{$row['issue_id']}'>
                  {$row['title']} — Issued to {$row['name']}
                </option>";
        }
      } else {
        echo "<option value=''>No issued books to return</option>";
      }
      ?>
    </select><br><br>

    <label for="return_date">Return Date:</label><br>
    <input type="date" name="return_date" required><br><br>

    <button type="submit" name="return">Return Book</button>
  </form>

  <?php
  if (isset($_POST['return'])) {
    $issue_id = $_POST['issue_id'];
    $return_date = $_POST['return_date'];

    // Update issue record with return date
    $update = "UPDATE issue_records SET return_date='$return_date' WHERE issue_id=$issue_id";

    if ($conn->query($update) === TRUE) {
      // Optional: increase available quantity after return
      $book_id_result = $conn->query("SELECT book_id FROM issue_records WHERE issue_id=$issue_id");
      if ($book_id_result && $book_id_result->num_rows > 0) {
        $book = $book_id_result->fetch_assoc();
        $book_id = $book['book_id'];

        // Update the quantity of the book
        $conn->query("UPDATE books SET quantity = quantity + 1 WHERE book_id = $book_id");
      }

      echo "<p class='success'>Book returned successfully!</p>";
    } else {
      echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
  }
  ?>
</body>
</html>
