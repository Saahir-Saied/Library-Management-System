<?php 
include 'db_connect.php'; 
include 'navbar.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Issue & Return</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Issue & Return</h2>

  <div class="options">
    <a href="issue_book.php">Issue Book</a>  
    <a href="return_book.php">Return Book</a>
  </div>

  <h3>Issued Books</h3>
  <table>
    <tr>
      <th>Issue ID</th>
      <th>Book Title</th>
      <th>Member Name</th>
      <th>Issue Date</th>
      <th>Return Date</th>
    </tr>
    
    <?php
    $result = $conn->query("SELECT ir.issue_id, b.title AS book_title, m.name AS member_name, ir.issue_date, ir.return_date FROM issue_records ir JOIN books b ON ir.book_id = b.book_id JOIN members m ON ir.member_id = m.member_id");
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['issue_id']}</td>
              <td>{$row['book_title']}</td>
              <td>{$row['member_name']}</td>
              <td>{$row['issue_date']}</td>
              <td>" . ($row['return_date'] ? $row['return_date'] : 'Not Returned') . "</td>
            </tr>";
    }
    ?>
  </table>
</body>
</html>