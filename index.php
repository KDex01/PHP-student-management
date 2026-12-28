<?php
include("includes/header.php");
include("database/database.php");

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
            <?php
            $select = "SELECT * FROM student";
            $result = mysqli_query($conn, $select);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                    <li>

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
                            <form method="post">
                                <input type="submit" name="edit" value="Edit" id="edit">
                                <input type="submit" name="delete" value="Delete" id="delete">
                                <input type="submit" name="more" value="More..." id="more">
                            </form>
                        </div>
                    </li>
            <?php
                    if (isset($_POST["delete"])) {
                        $delete = "DELETE FROM student WHERE studentId = {$row["studentId"]};";
                        try {
                            mysqli_query($conn, $delete);
                        } catch (mysqli_sql_exception $e) {
                            echo $e->getMessage();
                        }
                    }
                }
            } ?>
        </ul>
    </div>
</body>

</html>

<?php



mysqli_close($conn);

?>