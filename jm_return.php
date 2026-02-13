<?php
include 'db_connect.php';
include 'navbar.php';

if (!isset($_GET['jm_id'])) {
    die("Invalid Journal/Magazine ID.");
}

$jm_id = $_GET['jm_id'];

// Fetch JM details
$jm_sql = "SELECT * FROM jm WHERE jm_id = $jm_id";
$jm_data = mysqli_fetch_assoc(mysqli_query($conn, $jm_sql));

// Fetch active issue (return_time IS NULL)
$issue_sql = "
    SELECT j.issue_id, j.issue_time, m.member_id
    FROM issue_jm j
    LEFT JOIN members m ON j.member_id = m.member_id
    WHERE j.jm_id = $jm_id AND j.return_time IS NULL
    ORDER BY j.issue_time DESC LIMIT 1
";

$issue_data = mysqli_fetch_assoc(mysqli_query($conn, $issue_sql));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Return Journal/Magazine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Return Journal/Magazine</h2>

<p><strong>Title:</strong> <?php echo $jm_data['title']; ?></p>

<?php if ($issue_data) { ?>

    <!--<p><strong>Issued To:</strong> <?php echo $issue_data['name']; ?></p>-->
    <p><strong>Issued On:</strong> <?php echo $issue_data['issue_time']; ?></p>

    <form method="POST" action="jm_return_process.php">
        <input type="hidden" name="issue_id" value="<?php echo $issue_data['issue_id']; ?>">
        <button type="submit" class="submit-btn">Return</button>
    </form>

<?php } else { ?>

    <p style="color:red;"><strong>This item is not currently issued.</strong></p>

<?php } ?>

</body>
</html>
