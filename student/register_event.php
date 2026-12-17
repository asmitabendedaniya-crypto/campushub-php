<?php
session_start();
require '../includes/db_connect.php';

if (!isset($_GET["id"])) {
    header("Location: ../index.php");
    exit();
}

$eventId = $_GET["id"];

$eventQuery = "SELECT * FROM events WHERE event_id = ?";
$stmt = mysqli_prepare($conn, $eventQuery);
mysqli_stmt_bind_param($stmt, "i", $eventId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$event = mysqli_fetch_assoc($result);

if (!$event) {
    header("Location: ../index.php");
    exit();
}

$message = "";
$canRegister = true;

if (!isset($_SESSION["user_id"])) {
    $canRegister = false;
    $message = "Please log in as a student to register for this event.";
} elseif ($_SESSION["role"] != "student") {
    $canRegister = false;
    $message = "Only students can register for events.";
} else {
    $studentId = $_SESSION["user_id"];

    $countQuery = "SELECT COUNT(*) AS total FROM registrations WHERE event_id = ?";
    $stmt2 = mysqli_prepare($conn, $countQuery);
    mysqli_stmt_bind_param($stmt2, "i", $eventId);
    mysqli_stmt_execute($stmt2);
    $countResult = mysqli_stmt_get_result($stmt2);
    $countRow = mysqli_fetch_assoc($countResult);
    $registeredCount = $countRow["total"];

    $checkQuery = "SELECT * FROM registrations WHERE student_id = ? AND event_id = ?";
    $stmt3 = mysqli_prepare($conn, $checkQuery);
    mysqli_stmt_bind_param($stmt3, "ii", $studentId, $eventId);
    mysqli_stmt_execute($stmt3);
    $checkResult = mysqli_stmt_get_result($stmt3);

    if (mysqli_num_rows($checkResult) > 0) {
        $canRegister = false;
        $message = "You're already registered for this event.";
    } elseif ($registeredCount >= $event["total_seats"]) {
        $canRegister = false;
        $message = "Sorry, this event is fully booked.";
    }
}

$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && $canRegister) {
    $studentId = $_SESSION["user_id"];

    $insertQuery = "INSERT INTO registrations (student_id, event_id) VALUES (?, ?)";
    $stmt4 = mysqli_prepare($conn, $insertQuery);
    mysqli_stmt_bind_param($stmt4, "ii", $studentId, $eventId);

    if (mysqli_stmt_execute($stmt4)) {
        $success = true;
    } else {
        $message = "Something went wrong. You may already be registered for this event.";
    }
    $canRegister = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register for Event - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <main class="form-page">
        <div class="form-card">
            <h2><?php echo htmlspecialchars($event["event_title"]); ?></h2>
            <p><?php echo htmlspecialchars($event["event_description"]); ?></p>
            <p><strong>Date:</strong> <?php echo $event["event_date"]; ?></p>
            <p><strong>Time:</strong> <?php echo $event["event_time"]; ?></p>
            <p><strong>Venue:</strong> <?php echo htmlspecialchars($event["venue"]); ?></p>

            <?php if ($success) { ?>
                <div class="success-box">
                    <p>You're registered! See you there.</p>
                </div>
                <p class="form-footer-text"><a href="../index.php">Back to Home</a></p>
            <?php } elseif (!$canRegister) { ?>
                <div class="error-box">
                    <p><?php echo $message; ?></p>
                </div>
                <?php if (!isset($_SESSION["user_id"])) { ?>
                    <p class="form-footer-text"><a href="../auth/login.php">Login</a> or <a href="../auth/register.php">Register</a> to continue.</p>
                <?php } else { ?>
                    <p class="form-footer-text"><a href="../index.php">Back to Home</a></p>
                <?php } ?>
            <?php } else { ?>
                <form method="POST" action="register_event.php?id=<?php echo $eventId; ?>">
                    <button type="submit">Confirm Registration</button>
                </form>
                <p class="form-footer-text"><a href="../index.php">Cancel</a></p>
            <?php } ?>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
