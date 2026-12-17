<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "organizer") {
    header("Location: ../auth/login.php");
    exit();
}

require '../includes/db_connect.php';

$organizerId = $_SESSION["user_id"];

$query = "SELECT * FROM events WHERE organizer_id = ? ORDER BY event_date ASC";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $organizerId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$eventCount = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer Dashboard - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <div class="dashboard-header">
        <h2>Welcome, <?php echo htmlspecialchars($_SESSION["full_name"]); ?>!</h2>
        <p>Manage the events you've created.</p>
    </div>

    <main class="dashboard-content">

        <?php if (isset($_GET["added"]) && $_GET["added"] == "success") { ?>
            <div class="success-box"><p>Event created successfully!</p></div>
        <?php } ?>

        <?php if (isset($_GET["updated"]) && $_GET["updated"] == "success") { ?>
            <div class="success-box"><p>Event updated successfully!</p></div>
        <?php } ?>

        <?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "success") { ?>
            <div class="success-box"><p>Event deleted successfully!</p></div>
        <?php } ?>

        <div class="dashboard-toolbar">
            <h3>Your Events</h3>
            <a href="add_event.php" class="btn-small">+ Add New Event</a>
        </div>

        <?php if ($eventCount == 0) { ?>
            <div class="empty-state">
                <p>You haven't created any events yet. Click "Add New Event" to get started.</p>
            </div>
        <?php } else { ?>
            <div class="event-list">
                <?php while ($event = mysqli_fetch_assoc($result)) { ?>
                    <div class="event-card">
                        <h4><?php echo htmlspecialchars($event["event_title"]); ?></h4>
                        <p><?php echo htmlspecialchars($event["event_description"]); ?></p>
                        <p><strong>Date:</strong> <?php echo $event["event_date"]; ?></p>
                        <p><strong>Time:</strong> <?php echo $event["event_time"]; ?></p>
                        <p><strong>Venue:</strong> <?php echo htmlspecialchars($event["venue"]); ?></p>
                        <p><strong>Seats:</strong> <?php echo $event["total_seats"]; ?></p>

                        <div class="event-actions">
                            <a href="edit_event.php?id=<?php echo $event["event_id"]; ?>" class="btn-small">Edit</a>
                            <a href="delete_event.php?id=<?php echo $event["event_id"]; ?>" class="btn-small btn-danger">Delete</a>
                        </div>
                    </div>
                <?php } ?>
            </div>
        <?php } ?>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
