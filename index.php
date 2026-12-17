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
    <link rel="stylesheet" href="css/index.css">
</head>

<body>
    <div class="questionContainer">
        <h2>You do not have an account yet.</h2>
        <h4>Are you a student or Admin?</h4>
        <div class="registerBtn">
            <a href="register.php"><button style="background-color: darkblue" id="studentBtn">Student</button></a>
            <a href="admin.php"><button style="background-color: green" id="adminBtn">Admin</button></a>
        </div>
    </div>

    <div class="studentList">
        <ul>
            <li>
                <img src="img/wp11831807-berserk-skeleton-wallpapers.png" alt="profile" class="profilePic">
                <div class="studentInfo">
                    <h2>Student Name</h2>
                    <span>Class</span>
                    <span>Year</span>
                    <span>Semeter</span>
                    <span>Major</span>
                </div>
                <div class="studentBtn">
                    <button style="background-color: green;">Edit</button>
                    <button style="background-color: red;">Delete</button>
                    <button style="background-color: gray;">More...</button>
                </div>

            </li>
        </ul>
    </div>


</body>

</html>