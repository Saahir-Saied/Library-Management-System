<?php include 'db_connect.php';?>
<?php include 'navbar.php';?>
<?php
if (!isset($_POST['issue_id'])) {
    die("Invalid request.");
}

$issue_id = $_POST['issue_id'];

// Update return timestamp
$sql = "UPDATE issue_jm
        SET return_time = NOW() 
        WHERE issue_id = $issue_id";

mysqli_query($conn, $sql);

header("Location: journals_magazines.php?return=success");
exit();
?>