<?php include 'db_connect.php'; ?>
<?php include 'navbar.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>View Members</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>All Members</h2>
  <table border="1" class="styled-table">
    <tr>
      <th>Member ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
    </tr>
    <?php
    $sql = "SELECT * FROM Members";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
      while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['member_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['phone']}</td>
              </tr>";
      }
    } else {
      echo "<tr><td colspan='4'>No members found</td></tr>";
    }
    ?>
  </table>
</body>
</html>