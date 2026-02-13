<?php include 'db_connect.php'; ?>
<?php include 'navbar.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>Issue Journal/Magazine</title>
  <link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>
  <h2>Issue Journal / Magazine</h2>

  <form method="POST">
    <label for="jm_id">Select Journal / Magazine:</label><br>
    <select name="jm_id" required>
      <option value="">Select Journal / Magazine</option>
      <?php
      // Fetch all journals and magazines
      $jm = $conn->query("SELECT * FROM jm");

      if ($jm && $jm->num_rows > 0) {
        while ($row = $jm->fetch_assoc()) {
          echo "<option value='{$row['jm_id']}'> {$row['title']} </option>";
        }
      } else {
        echo "<option>No journals/magazines found</option>";
      }
      ?>
    </select><br><br>

    <label for="member_id">Select Member:</label><br>
    <select name="member_id" required>
      <option value="">Select Member</option>
      <?php
      // Fetch members
      $members = $conn->query("SELECT * FROM members");
      if ($members && $members->num_rows > 0) {
        while ($row = $members->fetch_assoc()) {
          echo "<option value='{$row['member_id']}'> {$row['name']} </option>";
        }
      }
      ?>
    </select><br><br>

    <button type="submit" name="issue">Issue</button>
  </form>

  <?php
  if (isset($_POST['issue'])) {
    $jm_id = $_POST['jm_id'];
    $member_id = $_POST['member_id'];

    // Insert issue record
    $issue_time = date('Y-m-d H:i:s');  

    $insert_issue = "
      INSERT INTO issue_jm (jm_id, member_id, issue_time) 
      VALUES ($jm_id, $member_id, '$issue_time')
    ";

    if ($conn->query($insert_issue) === TRUE) {
      echo "<p class='success'>Journal/Magazine issued successfully!</p>";
    } else {
      echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
  }
  ?>
</body>
</html>
