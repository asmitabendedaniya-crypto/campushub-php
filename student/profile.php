<?php
session_start();

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "student") {
    header("Location: ../auth/login.php");
    exit();
}

require '../includes/db_connect.php';

$userId = $_SESSION["user_id"];

$query = "SELECT * FROM users WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, "i", $userId);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

$errors = [];
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullName = $_POST["full_name"];
    $email = $_POST["email"];
    $currentPassword = $_POST["current_password"];
    $newPassword = $_POST["new_password"];
    $confirmNewPassword = $_POST["confirm_new_password"];

    if (empty($fullName) || empty($email)) {
        $errors[] = "Name and email are required.";
    }

    if ($email != $user["email"]) {
        $checkQuery = "SELECT user_id FROM users WHERE email = ? AND user_id != ?";
        $stmt2 = mysqli_prepare($conn, $checkQuery);
        mysqli_stmt_bind_param($stmt2, "si", $email, $userId);
        mysqli_stmt_execute($stmt2);
        $checkResult = mysqli_stmt_get_result($stmt2);

        if (mysqli_num_rows($checkResult) > 0) {
            $errors[] = "That email is already in use by another account.";
        }
    }

    $passwordToSave = $user["password"];

    if (!empty($newPassword) || !empty($confirmNewPassword)) {
        if (empty($currentPassword) || $currentPassword !== $user["password"]) {
            $errors[] = "Current password is incorrect.";
        } elseif ($newPassword !== $confirmNewPassword) {
            $errors[] = "New passwords do not match.";
        } else {
            $passwordToSave = $newPassword;
        }
    }

    if (empty($errors)) {
        $updateQuery = "UPDATE users SET full_name = ?, email = ?, password = ? WHERE user_id = ?";
        $stmt3 = mysqli_prepare($conn, $updateQuery);
        mysqli_stmt_bind_param($stmt3, "sssi", $fullName, $email, $passwordToSave, $userId);
        mysqli_stmt_execute($stmt3);

        $_SESSION["full_name"] = $fullName;

        $user["full_name"] = $fullName;
        $user["email"] = $email;
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <main class="form-page">
        <div class="form-card">
            <h2>My Profile</h2>

            <?php if ($success) { ?>
                <div class="success-box"><p>Profile updated successfully.</p></div>
            <?php } ?>

            <?php if (!empty($errors)) { ?>
                <div class="error-box">
                    <?php foreach ($errors as $error) { ?>
                        <p><?php echo $error; ?></p>
                    <?php } ?>
                </div>
            <?php } ?>

            <form method="POST" action="profile.php">
                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" placeholder="Required only to change password">

                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" placeholder="Leave blank to keep current password">

                <label for="confirm_new_password">Confirm New Password</label>
                <input type="password" id="confirm_new_password" name="confirm_new_password">

                <button type="submit">Save Changes</button>
            </form>

            <p class="form-footer-text"><a href="dashboard.php">Back to Dashboard</a></p>
        </div>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
