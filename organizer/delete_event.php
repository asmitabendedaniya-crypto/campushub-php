<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "organizer") {
    header("Location: ../auth/login.php");
    exit();
}

require '../includes/db_connect.php';

$organizerId = $_SESSION["user_id"];
$deleteError = "";

if (isset($_GET["delete"])) {
    $deleteId = $_GET["delete"];

    $deleteQuery = "DELETE FROM events WHERE event_id = ? AND organizer_id = ?";
    $stmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "ii", $deleteId, $organizerId);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: dashboard.php?deleted=success");
        exit();
    } else {
        $deleteError = "Cannot delete this event because students have already registered for it.";
        $eventId = $deleteId;
    }
} elseif (isset($_GET["id"])) {
    $eventId = $_GET["id"];
} else {
    header("Location: dashboard.php");
    exit();
}

$checkQuery = "SELECT * FROM events WHERE event_id = ? AND organizer_id = ?";
$stmt = mysqli_prepare($conn, $checkQuery);
mysqli_stmt_bind_param($stmt, "ii", $eventId, $organizerId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete Event - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <main class="form-page">
        <div class="form-card">
            <h2>Delete Event</h2>

            <?php if (!empty($deleteError)) { ?>
                <div class="error-box"><p><?php echo $deleteError; ?></p></div>
            <?php } ?>

            <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($event["event_title"]); ?></strong>? This cannot be undone.</p>

            <div class="event-actions">
                <a href="delete_event.php?delete=<?php echo $event['event_id']; ?>" class="btn-small btn-danger">Yes, Delete</a>
                <a href="dashboard.php" class="btn-small">Cancel</a>
            </div>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
