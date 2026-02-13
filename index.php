<?php
include 'db_connect.php';
include 'navbar.php';

// Fetch stats
$total_books = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM books"))['count'];
$total_members = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM members"))['count'];
$books_issued_today = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS count FROM issue_records WHERE DATE(issue_date) = CURDATE()"))['count'];

// Fetch recent activity (last 5 added books)
$recent_books = mysqli_query($conn, "SELECT title, author FROM books ORDER BY book_id DESC LIMIT 5");

// Fetch recent issued books (last 5)
$recent_issued = mysqli_query($conn, "SELECT b.title, m.name AS member_name FROM issue_records i 
                                      JOIN books b ON i.book_id = b.book_id 
                                      JOIN members m ON i.member_id = m.member_id
                                      ORDER BY i.issue_id DESC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Home</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        h2, h3 { color: #333; }
        .dashboard { display: flex; gap: 20px; flex-wrap: wrap; margin: 20px 0; }
        .card { background: #fff; padding: 20px; border-radius: 8px; flex: 1 1 200px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); text-align: center; }
        .stats { font-size: 24px; font-weight: bold; margin-top: 10px; }
        .section { margin-top: 30px; }
        .quick-actions { display: flex; gap: 20px; flex-wrap: wrap; }
        .quick-card { flex: 1 1 150px; background: #4CAF50; color: #fff; text-align: center; padding: 20px; border-radius: 8px; text-decoration: none; font-weight: bold; transition: 0.2s; }
        .quick-card:hover { background: #45a049; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #ddd; }
    </style>
</head>
<body>
    <h2>Welcome to the Library Management System</h2>
    <p>Use the navigation bar to access all features or check recent activity below.</p>

    <!-- Dashboard Stats -->
    <div class="dashboard">
        <div class="card">
            <h3>Total Books</h3>
            <div class="stats"><?= $total_books ?></div>
        </div>
        <div class="card">
            <h3>Total Members</h3>
            <div class="stats"><?= $total_members ?></div>
        </div>
        <div class="card">
            <h3>Books Issued Today</h3>
            <div class="stats"><?= $books_issued_today ?></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="section">
        <h3>Quick Actions</h3>
        <div class="quick-actions">
            <a href="add_book.php" class="quick-card">Add Book</a>
            <a href="issue_book.php" class="quick-card">Issue Book</a>
            <a href="return_book.php" class="quick-card">Return Book</a>
        </div>
    </div>

    <!-- Recent Books Added -->
    <div class="section">
        <h3>Recently Added Books</h3>
        <table>
            <tr><th>Title</th><th>Author</th></tr>
            <?php while($row = mysqli_fetch_assoc($recent_books)): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['author']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <!-- Recent Issued Books -->
    <div class="section">
        <h3>Recently Issued Books</h3>
        <table>
            <tr><th>Book Title</th><th>Member Name</th></tr>
            <?php while($row = mysqli_fetch_assoc($recent_issued)): ?>
            <tr>
                <td><?= htmlspecialchars($row['title']) ?></td>
                <td><?= htmlspecialchars($row['member_name']) ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>
</html>
