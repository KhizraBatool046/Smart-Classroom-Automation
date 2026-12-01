<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$result = $conn->query(
    "SELECT action, performed_by, created_at
     FROM activity_logs
     ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity History</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<h1>Activity History</h1>

    <div class="card">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($log = $result->fetch_assoc()): ?>
                <p>
                    <strong><?php echo htmlspecialchars($log['action']); ?></strong>
                    — <?php echo htmlspecialchars($log['performed_by'] ?? 'Unknown'); ?>
                    <br>
                    <small><?php echo htmlspecialchars($log['created_at']); ?></small>
                </p>
                <hr>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No activity recorded yet.</p>
        <?php endif; ?>
    </div>

    <a href="dashboard.php">Back to Dashboard</a>
</div>




<script src="js/theme.js"></script>
</body>
</html>
