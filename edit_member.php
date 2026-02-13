<?php
include 'db_connect.php';
include 'navbar.php';

if (isset($_GET['member_id'])) {
    $member_id = $_GET['member_id'];
    
    // Fetch the member details from the database
    $query = "SELECT * FROM members WHERE member_id = $member_id";
    $result = $conn->query($query);
    
    if ($result && $result->num_rows > 0) {
        $member = $result->fetch_assoc();
    } else {
        echo "<p class='error'>Member not found.</p>";
    }
}

// If form is submitted, update member details
if (isset($_POST['edit'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    
    // Update member in the database
    $update_query = "UPDATE members SET name = '$name', email = '$email', phone = '$phone', address = '$address' WHERE member_id = $member_id";
    
    if ($conn->query($update_query) === TRUE) {
        echo "<p class='success'>Member details updated successfully!</p>";
        header("Location: members.php"); // Redirect after success
        exit();
    } else {
        echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Member</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Edit Member</h2>

  <?php if (isset($member)) { ?>
    <form method="POST">
      <input type="text" name="name" placeholder="Member Name" value="<?php echo $member['name']; ?>" required><br>
      <input type="email" name="email" placeholder="Email" value="<?php echo $member['email']; ?>" required><br>
      <input type="text" name="phone" placeholder="Phone Number" value="<?php echo $member['phone']; ?>" required><br>
      <textarea name="address" placeholder="Address" required><?php echo $member['address']; ?></textarea><br><br>
      
      <button type="submit" name="edit">Save Changes</button>
    </form>
  <?php } else { ?>
    <p>No member selected for editing.</p>
  <?php } ?>
</body>
</html>
