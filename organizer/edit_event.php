<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "organizer") {
    header("Location: ../auth/login.php");
    exit();
}

require '../includes/db_connect.php';

$organizerId = $_SESSION["user_id"];

if (!isset($_GET["id"])) {
    header("Location: dashboard.php");
    exit();
}

$eventId = $_GET["id"];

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

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $eventTitle = $_POST["event_title"];
    $eventDescription = $_POST["event_description"];
    $eventDate = $_POST["event_date"];
    $eventTime = $_POST["event_time"];
    $venue = $_POST["venue"];
    $totalSeats = $_POST["total_seats"];

    if (empty($eventTitle) || empty($eventDate) || empty($eventTime) || empty($venue) || empty($totalSeats)) {
        $errors[] = "All fields except description are required.";
    }

    if (!empty($totalSeats) && $totalSeats <= 0) {
        $errors[] = "Total seats must be a positive number.";
    }

    if (empty($errors)) {
        $updateQuery = "UPDATE events SET event_title = ?, event_description = ?, event_date = ?, event_time = ?, venue = ?, total_seats = ? WHERE event_id = ? AND organizer_id = ?";
        $stmt = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($stmt, "sssssiii", $eventTitle, $eventDescription, $eventDate, $eventTime, $venue, $totalSeats, $eventId, $organizerId);
        mysqli_stmt_execute($stmt);

        header("Location: dashboard.php?updated=success");
        exit();
    } else {
        $event["event_title"] = $eventTitle;
        $event["event_description"] = $eventDescription;
        $event["event_date"] = $eventDate;
        $event["event_time"] = $eventTime;
        $event["venue"] = $venue;
        $event["total_seats"] = $totalSeats;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Event - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <main class="form-page">
        <div class="form-card">
            <h2>Edit Event</h2>

            <?php if (!empty($errors)) { ?>
                <div class="error-box">
                    <?php foreach ($errors as $error) { ?>
                        <p><?php echo $error; ?></p>
                    <?php } ?>
                </div>
            <?php } ?>

            <form method="POST" action="edit_event.php?id=<?php echo $eventId; ?>">
                <label for="event_title">Event Title</label>
                <input type="text" id="event_title" name="event_title" value="<?php echo htmlspecialchars($event['event_title']); ?>" required>

                <label for="event_description">Description</label>
                <textarea id="event_description" name="event_description" rows="4"><?php echo htmlspecialchars($event['event_description']); ?></textarea>

                <label for="event_date">Date</label>
                <input type="date" id="event_date" name="event_date" value="<?php echo htmlspecialchars($event['event_date']); ?>" required>

                <label for="event_time">Time</label>
                <input type="time" id="event_time" name="event_time" value="<?php echo htmlspecialchars($event['event_time']); ?>" required>

                <label for="venue">Venue</label>
                <input type="text" id="venue" name="venue" value="<?php echo htmlspecialchars($event['venue']); ?>" required>

                <label for="total_seats">Total Seats</label>
                <input type="number" id="total_seats" name="total_seats" min="1" value="<?php echo htmlspecialchars($event['total_seats']); ?>" required>

                <button type="submit">Save Changes</button>
            </form>

            <p class="form-footer-text"><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
