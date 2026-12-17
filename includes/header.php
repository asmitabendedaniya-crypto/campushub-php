<header>
    <h1>CampusHub</h1>

    <nav>
        <ul>
            <li><a href="/campushub/index.php">Home</a></li>

            <?php if (isset($_SESSION["user_id"])) { ?>
                <li><a href="/campushub/<?php echo $_SESSION["role"]; ?>/dashboard.php">Dashboard</a></li>
                <li><a href="/campushub/auth/logout.php">Logout</a></li>
            <?php } else { ?>
                <li><a href="/campushub/auth/login.php">Login</a></li>
                <li><a href="/campushub/auth/register.php">Register</a></li>
            <?php } ?>
        </ul>
    </nav>
</header>
