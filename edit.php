<?php
include("includes/header.php");
include("database/database.php");

$studentId = $_GET['student'];

//update student information
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["studentName"];
    $carrer = $_POST["major1"];
    $email = $_POST["email"];

    $update = mysqli_prepare($conn, "UPDATE student SET studentName = ?, major = ?, email = ? WHERE studentId = ?");
    mysqli_stmt_bind_param($update, "ssss", $name, $carrer, $email, $studentId);
    mysqli_stmt_execute($update);

    header("Location: index.php");
}

//Fetch old information
$stmt = mysqli_prepare($conn, "SELECT * FROM student WHERE studentId = ?");
mysqli_stmt_bind_param($stmt, "s", $studentId);
mysqli_stmt_execute($stmt);
$student = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$major = [
    "IT" => "Information Technology (IT)",
    "DMD" => "Digital Media Design (DMD)",
    "DAI" => "Data Science and AI Engineering (DAI)"
];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/update.css">
</head>

<body>
    <h1 id="edit">Update Student Information</h1>
    <div class="updateContainer">
        <form action="<?php htmlspecialchars($_SERVER["PHP_SELF"]) ?>" method="post">
            <label>Name : </label>
            <input type="text" name="studentName" value="<?php echo $student["studentName"] ?>">
            <label>Major : </label>
            <select name="major1">
                <?php foreach ($major as $key => $value) { ?>
                    <option value="<?php echo $key ?>" <?= ($student["major"] == $key) ? "selected" : "" ?>> <?php echo $value ?> </option>
                <?php } ?>
            </select>
            <label>Email : </label>
            <input type="email" name="email" value="<?php echo $student["email"] ?>">
            <input type="submit" name="update" value="Update">
        </form>
    </div>
</body>

</html>

<?php
mysqli_close($conn);
?>