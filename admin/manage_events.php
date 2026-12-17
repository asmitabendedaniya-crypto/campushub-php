<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    header("Location: ../auth/login.php");
    exit();
}

require '../includes/db_connect.php';

$deleteError = "";

if (isset($_GET["delete"])) {
    $deleteId = $_GET["delete"];

    $deleteQuery = "DELETE FROM events WHERE event_id = ?";
    $stmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $deleteId);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_events.php?deleted=success");
        exit();
    } else {
        $deleteError = "Cannot delete this event because students have already registered for it.";
    }
}

$eventToConfirm = null;
if (isset($_GET["confirm"])) {
    $confirmId = $_GET["confirm"];

    $confirmQuery = "SELECT * FROM events WHERE event_id = ?";
    $stmt = mysqli_prepare($conn, $confirmQuery);
    mysqli_stmt_bind_param($stmt, "i", $confirmId);
    mysqli_stmt_execute($stmt);
    $confirmResult = mysqli_stmt_get_result($stmt);
    $eventToConfirm = mysqli_fetch_assoc($confirmResult);
}

$query = "SELECT events.*, users.full_name AS organizer_name
          FROM events
          INNER JOIN users ON events.organizer_id = users.user_id
          ORDER BY events.event_date DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <div class="dashboard-header">
        <h2>Manage Events</h2>
        <p>View and remove events from the platform.</p>
    </div>

    <main class="dashboard-content">

        <?php if (!empty($deleteError)) { ?>
            <div class="error-box"><p><?php echo $deleteError; ?></p></div>
        <?php } ?>

        <?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "success") { ?>
            <div class="success-box"><p>Event deleted successfully.</p></div>
        <?php } ?>

        <?php if ($eventToConfirm) { ?>
            <div class="error-box">
                <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($eventToConfirm["event_title"]); ?></strong>? This cannot be undone.</p>
                <div class="event-actions">
                    <a href="manage_events.php?delete=<?php echo $eventToConfirm["event_id"]; ?>" class="btn-small btn-danger">Yes, Delete</a>
                    <a href="manage_events.php" class="btn-small">Cancel</a>
                </div>
            </div>
        <?php } ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Organizer</th>
                    <th>Date</th>
                    <th>Venue</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($event = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($event["event_title"]); ?></td>
                        <td><?php echo htmlspecialchars($event["organizer_name"]); ?></td>
                        <td><?php echo $event["event_date"]; ?></td>
                        <td><?php echo htmlspecialchars($event["venue"]); ?></td>
                        <td><a href="manage_events.php?confirm=<?php echo $event["event_id"]; ?>" class="btn-small btn-danger">Delete</a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
