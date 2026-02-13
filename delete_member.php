<?php include 'db_connect.php';?>
<?php include 'navbar.php';?>  <!--Include the navbar-->

<!DOCTYPE html>
<html>
<head>
  <title>Delete Member</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h2>Delete Member</h2>

  <?php
  // Fetch the member to delete
  if (isset($_GET['member_id'])) {
    $member_id = $_GET['member_id'];
    $member_query = "SELECT * FROM members WHERE member_id = $member_id";
    $member_result = $conn->query($member_query);
    
    if ($member_result && $member_result->num_rows > 0) {
      $member = $member_result->fetch_assoc();
    } else {
      echo "<p class='error'>Member not found.</p>";
    }
  }

  // Delete member when form is submitted
  if (isset($_POST['delete']) && isset($member)) {
    $delete_query = "DELETE FROM members WHERE member_id = $member_id";
    
    if ($conn->query($delete_query) === TRUE) {
      echo "<p class='success'>Member deleted successfully!</p>";
      header("Location: members.php");  // Redirect to members list page after successful deletion
      exit();  // Exit the script to stop further execution
    } else {
      echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
  }
  ?>

  <form method="POST">
    <p>Are you sure you want to delete the member: <strong><?php echo htmlspecialchars($member['name']); ?></strong>?</p>
    <button type="submit" name="delete">Yes, Delete Member</button>
    <a href="members.php">Cancel</a>
  </form>
</body>
</html> 