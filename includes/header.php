<?php
session_start();
?>

<head>
    <link rel="stylesheet" href="css/header1.css">
</head>

<header>
    <div class="container">
        <a href="index.php" style="text-decoration: none; color: white;">
            <h1>Student Management</h1>
        </a>
        <div class="button ">
            <div>
                <form action="header.php" method="post">
                    <input type="text">
                    <span>search</span>
                </form>
            </div>

            <?php if (!isset($_SESSION["username"])) { ?>
                <a href="register.php"><button class="register">Register</button></a>
                <a href="login.php"><button class="login">Log In</button></a>
            <?php } ?>

            <?php if (isset($_SESSION["username"])) { ?>
                <span class="username"><?php echo $_SESSION["username"]; ?></span>
            <?php } ?>

            <?php if (isset($_SESSION["username"])) { ?>
                <form method="post">
                    <input type="submit" name="logout" value="Log Out">
                </form>
            <?php } ?>
        </div>
    </div>
</header>

<?php

if (isset($_POST["logout"])) {
    session_destroy();
}

?>