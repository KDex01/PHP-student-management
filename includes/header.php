<?php
session_start();
?>

<head>
    <link rel="stylesheet" href="css/header.css">
</head>

<header>
    <div class="container">
        <a href="index.php" style="text-decoration: none; color: white;">
            <h1>Student Management</h1>
        </a>
        <div class="button">
            <div>
                <form action="header.php" method="post">
                    <input type="text">
                    <span>search</span>
                </form>
            </div>
            <a href="register.php"><button class="register">Register</button></a>
            <a href="login.php"><button class="login">Log In</button></a>
            <?php
            if (isset($_SESSION["username"])) { ?>
                <form method="post">
                    <input type="submit" class="logout" name="logout" value="Log Out">
                </form>
            <?php
            } else {
                echo "";
            } ?>
        </div>
        <?php
        if (isset($_SESSION["username"])) {
            echo $_SESSION["username"];
        } else {
            echo "";
        }
        ?>
    </div>
</header>

<?php

if (isset($_POST["logout"])) {
    session_destroy();
}

?>