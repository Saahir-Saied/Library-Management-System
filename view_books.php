<?php include 'db_connect.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>View Books</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>All Books</h2>

  <table>
    <tr>
      <th>ID</th>
      <th>Title</th>
      <th>Author</th>
      <th>Category</th>
      <th>Publisher ID</th>
      <th>Quantity</th>
      <th>Available</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM Books");
    if ($result && $result->num_rows > 0) {
      while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['book_id']}</td>
                <td>{$row['title']}</td>
                <td>{$row['author']}</td>
                <td>{$row['category']}</td>
                <td>{$row['publisher_id']}</td>
                <td>{$row['quantity']}</td>
                <td>" . ($row['available'] ? 'Yes' : 'No') . "</td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='7'>No books found.</td></tr>";
    }
    ?>
  </table>
</body>
</html>
