<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

require '../includes/db_connect.php';

$userCountResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users");
$userCountRow = mysqli_fetch_assoc($userCountResult);
$totalUsers = $userCountRow["total"];

$eventCountResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM events");
$eventCountRow = mysqli_fetch_assoc($eventCountResult);
$totalEvents = $eventCountRow["total"];

$regCountResult = mysqli_query($conn, "SELECT COUNT(*) AS total FROM registrations");
$regCountRow = mysqli_fetch_assoc($regCountResult);
$totalRegistrations = $regCountRow["total"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <div class="dashboard-header">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</h2>
        <p>Platform overview.</p>
    </div>

    <main class="dashboard-content">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalUsers; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalEvents; ?></div>
                <div class="stat-label">Total Events</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $totalRegistrations; ?></div>
                <div class="stat-label">Total Registrations</div>
            </div>
        </div>

        <div class="admin-links">
            <a href="manage_users.php" class="btn-small">Manage Users</a>
            <a href="manage_events.php" class="btn-small">Manage Events</a>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
