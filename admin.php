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
    <h1 class="loginH1">Admin</h1>
    <div class="loginContainer">
        <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
            <label>Uername :</label>
            <input type="text" name="username">
            <label>Password :</label>
            <input type="password" name="password">
            <input type="submit" name="login" value="Log In as Admin">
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
        $insert = "INSERT INTO admin (adminName, adminPassword)
                    VAlUES ('$username', '$password')";
        try {
            mysqli_query($conn, $insert);
            $_SESSION["username"] = $username;
            $_SESSION["password"] = $password;

            header("Location: index.php");
        } catch (mysqli_sql_exception $e) {
            echo "Error : " . $e->getMessage();
        }
    }
}

mysqli_close($conn);

?>