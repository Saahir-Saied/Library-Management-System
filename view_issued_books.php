<?php include 'db_connect.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>View Issued Books</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Issued Books</h2>

  <?php
  $sql = "SELECT ir.issue_id, m.name AS member_name, b.title AS book_title, 
                 ir.issue_date, ir.return_date
          FROM issue_records ir
          JOIN members m ON ir.member_id = m.member_id
          JOIN books b ON ir.book_id = b.book_id";

  $result = $conn->query($sql);

  if ($result && $result->num_rows > 0) {
      echo "<table border='1'>
              <tr>
                <th>Issue ID</th>
                <th>Member Name</th>
                <th>Book Title</th>
                <th>Issue Date</th>
                <th>Return Date</th>
              </tr>";
      while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['issue_id']}</td>
                  <td>{$row['member_name']}</td>
                  <td>{$row['book_title']}</td>
                  <td>{$row['issue_date']}</td>
                  <td>" . ($row['return_date'] ?: '-') . "</td>
                </tr>";
      }
      echo "</table>";
  } else {
      echo "<p>No issued books found.</p>";
  }

  $conn->close();
  ?>
</body>
</html>