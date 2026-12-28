<?php
include("database/database.php");
include("includes/header.php");

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>student-management</title>
    <link rel="stylesheet" href="css/register1.css">
</head>

<body>
    <h1 class="registerH1">Register as Student</h1>
    <div class="studentRegister">
        <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
            <label>Student Name : </label>
            <input type="text" name="studentName">
            Sex :
            <div>
                <input type="radio" value="Male" name="sex"> Male
                <input type="radio" value="Female" name="sex"> Female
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $studentName = filter_input(INPUT_POST, "studentName", FILTER_SANITIZE_SPECIAL_CHARS);
    $password = filter_input(INPUT_POST, "password", FILTER_SANITIZE_SPECIAL_CHARS);
    $studentId = filter_input(INPUT_POST, "studentId", FILTER_SANITIZE_SPECIAL_CHARS);
    $studentEmail = filter_input(INPUT_POST, "studentEmail", FILTER_VALIDATE_EMAIL);

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sex = $_POST["sex"];
    $major = $_POST["major"];

    if (empty($studentName)) {
        echo "Please enter student name";
    } elseif (empty($password)) {
        echo "Please enter password";
    } elseif (empty($studentId)) {
        echo "Please enter student ID";
    } elseif (empty($studentEmail)) {
        echo "Please enter Email";
    } elseif (empty($major)) {
        echo "Please select major";
    } elseif (empty($sex)) {
        echo "Please select sex";
    } else {
        $insert = "INSERT INTO student(studentName, sex, password, studentId, email, major)
                VALUES ('$studentName', '$sex', '$hash', '$studentId', '$studentEmail', '$major')";
        try {
            mysqli_query($conn, $insert);
            $_SESSION["username"] = $studentName;
            $_SESSION["password"] = $password;
            header("Location: index.php");
        } catch (mysqli_sql_exception $e) {
            echo "Error : $e";
        }
    }
}

echo

mysqli_close($conn);
?>