<?php
session_start();
require '../includes/db_connect.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    if (empty($email) || empty($password)) {
        $errors[] = "Both email and password are required.";
    }

    if (empty($errors)) {
        $query = "SELECT user_id, full_name, password, role FROM users WHERE email = ?";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if (!$user) {
            $errors[] = "Invalid email or password.";
        } else {
            if ($password === $user["password"]) {

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["role"] = $user["role"];

                if ($user["role"] == "student") {
                    header("Location: ../student/dashboard.php");
                    exit();
                } elseif ($user["role"] == "organizer") {
                    header("Location: ../organizer/dashboard.php");
                    exit();
                } elseif ($user["role"] == "admin") {
                    header("Location: ../admin/dashboard.php");
                    exit();
                }

            } else {
                $errors[] = "Invalid email or password.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <main class="form-page">
        <div class="form-card">
            <h2>Login to CampusHub</h2>

            <?php if (isset($_GET["registered"]) && $_GET["registered"] == "success") { ?>
                <div class="success-box">
                    <p>Registration successful! Please log in.</p>
                </div>
            <?php } ?>

            <?php if (!empty($errors)) { ?>
                <div class="error-box">
                    <?php foreach ($errors as $error) { ?>
                        <p><?php echo $error; ?></p>
                    <?php } ?>
                </div>
            <?php } ?>

            <form method="POST" action="login.php">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <button type="submit">Login</button>
            </form>

            <p class="form-footer-text">Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
