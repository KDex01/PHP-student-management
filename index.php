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
    <link rel="stylesheet" href="css/index1.css">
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
            <?php
            $select = "SELECT * FROM student";
            $result = mysqli_query($conn, $select);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {

            ?>
                    <li>
                        <div class="listContainer">
                            <img src="img/wp11831807-berserk-skeleton-wallpapers.png" alt="profile" class="profilePic">
                            <div class="studentInfo">
                                <div id="name">
                                    <h2><?php echo $row["studentName"]; ?></h2>
                                </div>
                                <div class="info">
                                    <span>ID: <?php echo $row["studentId"]; ?></span>
                                    <span>Sex: <?php echo $row["sex"]; ?></span>
                                    <span>Major: <?php echo $row["major"]; ?></span>
                                    <span>Email: <?php echo $row["email"]; ?></span>
                                </div>
                            </div>
                            <div class="studentBtn">
                                <button style="background-color: green;">Edit</button>
                                <button style="background-color: red;">Delete</button>
                                <button style="background-color: gray;">More...</button>
                            </div>
                        </div>

                    </li>
            <?php }
            } ?>
        </ul>
    </div>


</body>

</html>

<?php

mysqli_close($conn);

?>