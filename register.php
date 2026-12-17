<?php
include("includes/header.php");
include("database.php");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student-management</title>
    <link rel="stylesheet" href="css/register.css">
</head>

<body>
    <h1 class="registerH1">Register as Student</h1>
    <div class="studentRegister">
        <form action="index.php" method="post">
            <label>Student Name : </label>
            <input type="text" name="studentName">
            Sex :
            <div>
                <input type="radio" value="male" name="sex"> Male
                <input type="radio" value="female" name="sex"> Female
            </div>

            <label>Password :</label>
            <input type="password" name="password">
            <label>ID : </label>
            <input type="text" name="studentId">
            <label>Email :</label>
            <input type="text" name="studentEmail">
            <label>Major : </label>
            <select name="major">
                <option value="IT">Information Technology (IT)</option>
                <option value="DMD">Digital Media Design (DMD)</option>
                <option value="DAI">Data Science and AI Engineering (DAI)</option>
            </select>
            <input type="submit" name="register" value="Register">
        </form>
        <p><?php $error = ""; ?></p>
    </div>


</body>

</html>

<?php

if ($_SERVER["REQUEST_METHOD"] == "post") {

    $studentName = filter_input(INPUT_POST, "studentName", FILTER_SANITIZE_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);
    $studentId = filter_input(INPUT_POST, "studentId", FILTER_SANITIZE_SPECIAL_CHARS);
    $studentEmail = filter_input(INPUT_POST, "studentEmail", FILTER_VALIDATE_EMAIL);

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sex = $_POST["sex"];
    $major = $_POST["major"];

    if (empty($studentName)) {
        $err = "Please enter student name";
    } elseif (empty($password)) {
        $err = "Please enter password";
    }
}

?>