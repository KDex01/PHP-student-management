<?php
include("includes/header.php");
include("database/database.php");

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete"])) {
    $studentId = $_POST["student"];

    $stmt = mysqli_prepare($conn, "DELETE FROM student WHERE studentId = ?");
    mysqli_stmt_bind_param($stmt, "s", $studentId);
    mysqli_stmt_execute($stmt);

    //header("Location: {$_SERVER["PHP_SELF"]}");
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit"])) {
    $sudentId = $_POST["studentId"];
    header("Location: edit.php?student=" . urldecode($sudentId));
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student-management</title>
    <link rel="stylesheet" href="css/index.css">
    <style>
        <?php if (isset($_SESSION["username"])) { ?>.questionContainer {
            display: none;
        }

        <?php } ?>
    </style>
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
                                <input type="hidden" name="studentId" value="<?php echo htmlspecialchars($row["studentId"]) ?>">
                                <input type="submit" name="edit" value="Edit" id="edit">
                                <input type="submit" name="delete" value="Delete" id="delete">
                                <input type="submit" name="more" value="More..." id="more">
                            </form>
                        </div>
                    </li>
            <?php
                }
            } ?>
        </ul>
    </div>
</body>

</html>

<?php





mysqli_close($conn);

?>