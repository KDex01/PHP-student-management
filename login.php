<?php
include("includes/header.php");
include("database/database.php");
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
        <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
            <label>Uername :</label>
            <input type="text" name="username">
            <label>Password :</label>
            <input type="password" name="password">
            <input type="submit" name="login" value="Log In">
        </form>
    </div>
</body>

</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = filter_input(INPUT_POST, "username", FILTER_SANITIZE_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);



    if (empty($username)) {
        echo "Please enter username";
    } elseif (empty($password)) {
        echo "Please enter password";
    } else {
        $selectUsername = "SELECT studentName, password FROM student";
        $result = mysqli_query($conn, $selectUsername);

        if (mysqli_num_rows($result) > 0) {
            while ($found = mysqli_fetch_assoc($result)) {
                if ($username == $found["studentName"] && $password == $found["password"]) {

                    $_SESSION["username"] = $username;
                    header("Location: index.php");
                }
            }
        }
    }
}


mysqli_close($conn);
?>