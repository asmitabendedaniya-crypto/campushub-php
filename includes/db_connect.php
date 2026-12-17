<?php
    // ---------- Database connection settings ----------
    $db_host = "localhost";      // The server where MySQL is running (our own computer)
    $db_user = "root";           // Default XAMPP MySQL username
    $db_pass = "";                // Default XAMPP MySQL password (blank by default)
    $db_name = "campushub_db";    // The database we created in Phase 3

    // ---------- Create the connection ----------
    mysqli_report(MYSQLI_REPORT_OFF);
    $conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

    // ---------- Check if the connection failed ----------
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
?>
