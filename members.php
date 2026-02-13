<?php 
include 'db_connect.php'; 
include 'navbar.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Members</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Members</h2>

  <div class="options">
    <a href="add_member.php">Add Member</a>  
  </div>

  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>Address</th>
      <th>Actions</th>
    </tr>
    
    <?php
    $result = $conn->query("SELECT * FROM members");
    // Display each book in the table
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>" . htmlspecialchars($row['name']) . "</td>
                <td>" . htmlspecialchars($row['email']) . "</td>
                <td>" . htmlspecialchars($row['phone']) . "</td>
                <td>" . htmlspecialchars($row['address']) . "</td>
                <td>
                  <a href='edit_member.php?member_id=" . $row['member_id'] . "'>Edit</a> | 
                  <a href='delete_member.php?member_id=" . $row['member_id'] . "'>Delete</a>
                </td>
              </tr>";
    }
    ?>
  </table>
</body>
</html>