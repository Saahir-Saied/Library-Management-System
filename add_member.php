<?php include 'db_connect.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Member</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Add Member</h2>
  <form method="POST">
    <input type="text" name="name" placeholder="Name" required><br>
    <input type="email" name="email" placeholder="Email"><br>
    <input type="text" name="phone" placeholder="Phone"><br>
    <input type="text" name="address" placeholder="Address"><br>
    <button type="submit" name="add_member">Add Member</button>
  </form>

  <?php
  if (isset($_POST['add_member'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $sql = "INSERT INTO members (name, email, phone, address)
            VALUES ('$name', '$email', '$phone', '$address')";
    if ($conn->query($sql) === TRUE) {
      echo "<p class='success'>Member added successfully!</p>";
    } else {
      echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
  }
  ?>

</body>
</html>