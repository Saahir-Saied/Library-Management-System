<?php include 'db_connect.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Issue Book</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <h2>Issue Book</h2>

  <form method="POST">
    <label for="book_id">Select Book:</label><br>
    <select name="book_id" required>
      <option value="">Select Book</option>
      <?php
      // Fetch books with quantity > 0 (books available to issue)
      $books = $conn->query("SELECT * FROM books WHERE quantity > 0");
      
      if ($books && $books->num_rows > 0) {
        while ($row = $books->fetch_assoc()) {
          echo "<option value='{$row['book_id']}'>
                  {$row['title']} — Available: {$row['quantity']} copies
                </option>";
        }
      } else {
        echo "<option value=''>No books available for issue</option>";
      }
      ?>
    </select><br><br>

    <label for="member_id">Select Member:</label><br>
    <select name="member_id" required>
      <option value="">Select Member</option>
      <?php
      // Fetch members
      $members = $conn->query("SELECT * FROM members");
      if ($members && $members->num_rows > 0) {
        while ($row = $members->fetch_assoc()) {
          echo "<option value='{$row['member_id']}'> {$row['name']} </option>";
        }
      }
      ?>
    </select><br><br>

    <button type="submit" name="issue">Issue Book</button>
  </form>

  <?php
  if (isset($_POST['issue'])) {
    $book_id = $_POST['book_id'];
    $member_id = $_POST['member_id'];

    // Insert the issue record
    $issue_date = date('Y-m-d');  // assuming today's date
    $insert_issue = "INSERT INTO issue_records (book_id, member_id, issue_date) VALUES ($book_id, $member_id, '$issue_date')";

    if ($conn->query($insert_issue) === TRUE) {
      // Decrement the quantity of the issued book by 1
      $update_book = "UPDATE books SET quantity = quantity - 1 WHERE book_id = $book_id";
      $conn->query($update_book);

      // Optionally, if quantity becomes 0, mark the book as unavailable
      $book_check = $conn->query("SELECT quantity FROM books WHERE book_id = $book_id");
      $book = $book_check->fetch_assoc();
      if ($book['quantity'] == 0) {
        $conn->query("UPDATE books SET available = 0 WHERE book_id = $book_id");
      }

      echo "<p class='success'>Book issued successfully!</p>";
    } else {
      echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
  }
  ?>
</body>
</html>
