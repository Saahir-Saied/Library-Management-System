<?php
include 'db_connect.php';
include 'navbar.php';  // Include the navbar

// Fetch all books from the database along with the publisher's name
$sql = "SELECT jm.*, publishers.name AS publisher_name 
        FROM jm 
        LEFT JOIN publishers ON jm.publisher_id = publishers.publisher_id";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Journals/Magazines</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>View Journals/Magazines</h2>
  
  <div class="add-book">
    <a href="jm_add.php">Add Item</a>
  </div>

  <table>
    <tr>
      <th>Title</th>
      <th>Author</th>
      <th>Type</th>
      <th>Category</th>
      <th>Publisher</th>
      <th>Quantity</th>
      <th>Actions</th>
      <th>Issue</th>
      <th>Return</th>
    </tr>
    
    <?php
    // Display each book in the table
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['title']) . "</td>
                <td>" . htmlspecialchars($row['author']) . "</td>
                <td>" . htmlspecialchars($row['type']) . "</td>
                <td>" . htmlspecialchars($row['category']) . "</td>
                <td>" . htmlspecialchars($row['publisher_name']) . "</td>
                <td>" . htmlspecialchars($row['quantity']) . "</td>
                <td>
                  <a href='jm_edit.php?jm_id=" . $row['jm_id'] . "'>Edit</a> | 
                  <a href='jm_delete.php?jm_id=" . $row['jm_id'] . "'>Delete</a>
                </td>
                <td><a href='jm_issue.php?jm_id=" . $row['jm_id'] . "'>Issue</a></td>
                <td><a href='jm_return.php?jm_id=" . $row['jm_id'] . "'>Return</a></td>
              </tr>";
    }
    ?>
  </table>
</body>
</html>
