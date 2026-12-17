<?php
session_start();
require 'includes/db_connect.php';

$query = "SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC";
$result = mysqli_query($conn, $query);
$eventCount = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub - College Event Management System</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include 'includes/header.php'; ?>

    <main>
        <section class="hero">
            <div class="hero-content">
                <h2>Welcome to CampusHub</h2>
                <p>One platform for every college event. Discover, register, and never miss another announcement again.</p>
                <a href="/campushub/auth/register.php" class="btn">Get Started</a>
                <a href="#events" class="btn btn-outline">Browse Events</a>
            </div>
        </section>

        <section class="dashboard-content" id="events">
            <h3 class="section-title">Upcoming Events</h3>
            <p class="section-subtitle">Pick an event and register in a single click.</p>

            <?php if ($eventCount == 0) { ?>
                <div class="empty-state">
                    <p>No upcoming events right now. Check back soon!</p>
                </div>
            <?php } else { ?>
                <div class="event-list">
                    <?php while ($event = mysqli_fetch_assoc($result)) {

                        $countQuery = "SELECT COUNT(*) AS total FROM registrations WHERE event_id = ?";
                        $countStmt = mysqli_prepare($conn, $countQuery);
                        mysqli_stmt_bind_param($countStmt, "i", $event["event_id"]);
                        mysqli_stmt_execute($countStmt);
                        $countResult = mysqli_stmt_get_result($countStmt);
                        $countRow = mysqli_fetch_assoc($countResult);
                        $seatsLeft = $event["total_seats"] - $countRow["total"];

                        $eventTimestamp = strtotime($event["event_date"]);
                        $eventMonth = date("M", $eventTimestamp);
                        $eventDay = date("d", $eventTimestamp);
                        $eventYear = date("Y", $eventTimestamp);
                    ?>
                        <div class="event-card event-row">
                            <div class="event-date-badge">
                                <div class="event-month"><?php echo $eventMonth; ?></div>
                                <div class="event-day"><?php echo $eventDay; ?></div>
                                <div class="event-year"><?php echo $eventYear; ?></div>
                            </div>

                            <div class="event-info">
                                <h4><?php echo htmlspecialchars($event["event_title"]); ?></h4>
                                <p><?php echo htmlspecialchars($event["event_description"]); ?></p>
                                <p><strong>Time:</strong> <?php echo $event["event_time"]; ?></p>
                                <p><strong>Venue:</strong> <?php echo htmlspecialchars($event["venue"]); ?></p>
                                <p><strong>Seats Left:</strong> <?php echo $seatsLeft; ?> / <?php echo $event["total_seats"]; ?></p>

                                <div class="event-actions">
                                    <?php if ($seatsLeft <= 0) { ?>
                                        <p class="event-full">This event is full.</p>
                                    <?php } else { ?>
                                        <a href="/campushub/student/register_event.php?id=<?php echo $event["event_id"]; ?>" class="btn-small">Register</a>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>

        <section class="features">
            <h3 class="section-title">Built for Every Role on Campus</h3>
            <ul class="cards">
                <li class="card">
                    <div class="card-icon">🎓</div>
                    <h4>Student</h4>
                    <p>Browse upcoming events and register in a single click.</p>
                </li>
                <li class="card">
                    <div class="card-icon">📋</div>
                    <h4>Organizer</h4>
                    <p>Create and manage your own events with ease.</p>
                </li>
                <li class="card">
                    <div class="card-icon">🛡️</div>
                    <h4>Admin</h4>
                    <p>Oversee every user and event across the platform.</p>
                </li>
            </ul>
        </section>
    </main>

    <?php include 'includes/footer.php'; ?>

</body>
</html>
