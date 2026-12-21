<?php
include("includes/header.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="css/login1.css">
</head>

<body>
    <h1 class="loginH1">Log In</h1>
    <div class="loginContainer">
        <form action="index.php" method="post">
            <label>Uername :</label>
            <input type="text" name="username">
            <label>Password :</label>
            <input type="password" name="password">
            <input type="submit" name="login" value="Log In">
        </form>
    </div>
</body>

</html>