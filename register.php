<?php
include("includes/header.php");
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
    </div>


</body>

</html>

<?php



?>