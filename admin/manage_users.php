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

    $deleteQuery = "DELETE FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $deleteQuery);
    mysqli_stmt_bind_param($stmt, "i", $deleteId);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: manage_users.php?deleted=success");
        exit();
    } else {
        $deleteError = "Cannot delete this user because they have existing events or registrations linked to their account.";
    }
}

$userToConfirm = null;
if (isset($_GET["confirm"])) {
    $confirmId = $_GET["confirm"];

    $confirmQuery = "SELECT * FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $confirmQuery);
    mysqli_stmt_bind_param($stmt, "i", $confirmId);
    mysqli_stmt_execute($stmt);
    $confirmResult = mysqli_stmt_get_result($stmt);
    $userToConfirm = mysqli_fetch_assoc($confirmResult);
}

$query = "SELECT * FROM users ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - CampusHub</title>
    <link rel="stylesheet" href="/campushub/css/style.css">
</head>
<body>

    <?php include '../includes/header.php'; ?>

    <div class="dashboard-header">
        <h2>Manage Users</h2>
        <p>View and remove user accounts.</p>
    </div>

    <main class="dashboard-content">

        <?php if (!empty($deleteError)) { ?>
            <div class="error-box"><p><?php echo $deleteError; ?></p></div>
        <?php } ?>

        <?php if (isset($_GET["deleted"]) && $_GET["deleted"] == "success") { ?>
            <div class="success-box"><p>User deleted successfully.</p></div>
        <?php } ?>

        <?php if ($userToConfirm) { ?>
            <div class="error-box">
                <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($userToConfirm["full_name"]); ?></strong> (<?php echo htmlspecialchars($userToConfirm["email"]); ?>)? This cannot be undone.</p>
                <div class="event-actions">
                    <a href="manage_users.php?delete=<?php echo $userToConfirm["user_id"]; ?>" class="btn-small btn-danger">Yes, Delete</a>
                    <a href="manage_users.php" class="btn-small">Cancel</a>
                </div>
            </div>
        <?php } ?>

        <table class="data-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($user = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user["full_name"]); ?></td>
                        <td><?php echo htmlspecialchars($user["email"]); ?></td>
                        <td><?php echo htmlspecialchars($user["role"]); ?></td>
                        <td><?php echo $user["created_at"]; ?></td>
                        <td>
                            <?php if ($user["user_id"] != $_SESSION["user_id"]) { ?>
                                <a href="manage_users.php?confirm=<?php echo $user["user_id"]; ?>" class="btn-small btn-danger">Delete</a>
                            <?php } else { ?>
                                <span>(You)</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </main>

    <?php include '../includes/footer.php'; ?>

</body>
</html>
