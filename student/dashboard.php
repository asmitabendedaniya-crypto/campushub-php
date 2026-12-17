<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {
    header("Location: ../auth/login.php");
    exit();
}

require '../includes/db_connect.php';

$userId = $_SESSION["user_id"];

$regQuery = "SELECT events.*
             FROM registrations
             INNER JOIN events ON registrations.event_id = events.event_id
             WHERE registrations.student_id = ?
             ORDER BY events.event_date ASC";
$stmt = mysqli_prepare($conn, $regQuery);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$regResult = mysqli_stmt_get_result($stmt);
$regCount = mysqli_num_rows($regResult);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <div class="dashboard-header">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</h2>
        <p>Your personal dashboard.</p>
    </div>

    <main class="dashboard-content">
        <div class="dashboard-toolbar">
            <h3>My Registered Events</h3>
            <a href="profile.php" class="btn-small">Edit Profile</a>
        </div>

        <?php if ($regCount == 0) { ?>
            <div class="empty-state">
                <p>You haven't registered for any events yet. Browse events on the <a href="/campushub/index.php">home page</a>.</p>
            </div>
        <?php } else { ?>
            <div class="event-list">
                <?php while ($event = mysqli_fetch_assoc($regResult)) { ?>
                    <div class="event-card">
                        <h4><?php echo htmlspecialchars($event["event_title"]); ?></h4>
                        <p><strong>Date:</strong> <?php echo $event["event_date"]; ?></p>
                        <p><strong>Time:</strong> <?php echo $event["event_time"]; ?></p>
                        <p><strong>Venue:</strong> <?php echo htmlspecialchars($event["venue"]); ?></p>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
