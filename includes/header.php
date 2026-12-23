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
                <input type="text">
                <span>search</span>
            </div>
            <a href="register.php"><button class="register">Register</button></a>
            <a href="login.php"><button class="login">Log In</button></a>
            <button class="logout" name="Logout" value="logout">Log Out</button>
        </div>
        <?php
        echo $_SESSION["username"];
        ?>
    </div>
</header>

<?php


?>