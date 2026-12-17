<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "organizer") {
    header("Location: ../auth/login.php");
    exit();
}

require '../includes/db_connect.php';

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
        $organizerId = $_SESSION["user_id"];

        $insertQuery = "INSERT INTO events (event_title, event_description, event_date, event_time, venue, total_seats, organizer_id) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $insertQuery);
        mysqli_stmt_bind_param($stmt, "sssssii", $eventTitle, $eventDescription, $eventDate, $eventTime, $venue, $totalSeats, $organizerId);
        mysqli_stmt_execute($stmt);

        header("Location: dashboard.php?added=success");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Event - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <main class="form-page">
        <div class="form-card">
            <h2>Add New Event</h2>

            <?php if (!empty($errors)) { ?>
                <div class="error-box">
                    <?php foreach ($errors as $error) { ?>
                        <p><?php echo $error; ?></p>
                    <?php } ?>
                </div>
            <?php } ?>

            <form method="POST" action="add_event.php">
                <label for="event_title">Event Title</label>
                <input type="text" id="event_title" name="event_title" value="<?php echo isset($_POST['event_title']) ? htmlspecialchars($_POST['event_title']) : ''; ?>" required>

                <label for="event_description">Description</label>
                <textarea id="event_description" name="event_description" rows="4"><?php echo isset($_POST['event_description']) ? htmlspecialchars($_POST['event_description']) : ''; ?></textarea>

                <label for="event_date">Date</label>
                <input type="date" id="event_date" name="event_date" value="<?php echo isset($_POST['event_date']) ? htmlspecialchars($_POST['event_date']) : ''; ?>" required>

                <label for="event_time">Time</label>
                <input type="time" id="event_time" name="event_time" value="<?php echo isset($_POST['event_time']) ? htmlspecialchars($_POST['event_time']) : ''; ?>" required>

                <label for="venue">Venue</label>
                <input type="text" id="venue" name="venue" value="<?php echo isset($_POST['venue']) ? htmlspecialchars($_POST['venue']) : ''; ?>" required>

                <label for="total_seats">Total Seats</label>
                <input type="number" id="total_seats" name="total_seats" min="1" value="<?php echo isset($_POST['total_seats']) ? htmlspecialchars($_POST['total_seats']) : ''; ?>" required>

                <button type="submit">Create Event</button>
            </form>

            <p class="form-footer-text"><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
