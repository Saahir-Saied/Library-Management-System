<?php
include 'db_connect.php';
include 'navbar.php';  // Include the navbar

// Fetch all books from the database along with the publisher's name
$sql = "SELECT books.*, publishers.name AS publisher_name 
        FROM books 
        LEFT JOIN publishers ON books.publisher_id = publishers.publisher_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Books</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>View Books</h2>
  
  <div class="add-book">
    <a href="add_book.php">Add Book</a>
  </div>

  <table>
    <tr>
      <th>Title</th>
      <th>Author</th>
      <th>Category</th>
      <th>Publisher</th>
      <th>Quantity</th>
      <th>Actions</th>
    </tr>
    
    <?php
    // Display each book in the table
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['title']) . "</td>
                <td>" . htmlspecialchars($row['author']) . "</td>
                <td>" . htmlspecialchars($row['category']) . "</td>
                <td>" . htmlspecialchars($row['publisher_name']) . "</td>
                <td>" . htmlspecialchars($row['quantity']) . "</td>
                <td>
                  <a href='edit_book.php?book_id=" . $row['book_id'] . "'>Edit</a> | 
                  <a href='delete_book.php?book_id=" . $row['book_id'] . "'>Delete</a>
                </td>
              </tr>";
    }
    ?>
  </table>
</body>
</html>
