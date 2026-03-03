<?php
session_start();

if (!isset($_SESSION['teacherUsername'])) {
    header('Location:teachersLogin.php');
    exit();
}
include 'connection.php';

$TName = $_SESSION['teacherName'];
$currentTerm = $_SESSION['currentTerm'];
$currentYear = $_SESSION['currentYear'];
$teacherSubject = $_SESSION['teacherSubject'];
$teacherClass = $_SESSION['teacherClass'];
$subjectID = $_SESSION['subjectID'];
$ClassId = $_SESSION['classID'];

$idStudent = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstCAscore = mysqli_real_escape_string($conn, $_POST['firstCA']);
    $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $sql = "UPDATE score_table SET first_ca= $firstCAscore WHERE s_id= $idStudent AND subject_id=$subjectID";
        if (mysqli_query($conn, $sql)) {
            $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID";
            $result = mysqli_query($conn,  $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $firstCaScore = $row['first_ca'];
                    $secondCaScore = $row['second_ca'];
                    $firstAssgScore = $row['first_assignment'];
                    $secondAssgScore = $row['second_assignment'];
                    $examScore = $row['exams_score'];
                    $totalScore = $firstCaScore + $secondCaScore + $firstAssgScore + $secondAssgScore + $examScore;

                    $sql = "UPDATE score_table SET score = $totalScore WHERE s_id= $idStudent AND subject_id=$subjectID AND current_year='$currentYear' AND current_term='$currentTerm'";
                    if (mysqli_query($conn, $sql)) {
                        header('Location:updateFirstCAProcessor.php?id=' . $idStudent);
                        exit();
                    }
                }
            }
        }
    }

    $sql = "INSERT INTO score_table(s_id, class_id, subject_id, first_ca,current_term, current_year ) VALUES($idStudent, $ClassId, $subjectID,$firstCAscore,'$currentTerm','$currentYear')";
    if (mysqli_query($conn, $sql)) {
        $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID AND current_year='$currentYear' AND current_term='$currentTerm'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $firstCaScore = $row['first_ca'];
                $secondCaScore = $row['second_ca'];
                $firstAssgScore = $row['first_assignment'];
                $secondAssgScore = $row['second_assignment'];
                $examScore = $row['exams_score'];
                $totalScore = $firstCaScore + $secondCaScore + $firstAssgScore + $secondAssgScore + $examScore;

                $sql = "UPDATE score_table SET score = $totalScore WHERE s_id= $idStudent AND subject_id= $subjectID AND current_year='$currentYear' AND current_term='$currentTerm'";
                if (mysqli_query($conn, $sql)) {
                    header('Location:updateFirstCAProcessor.php?id=' . $idStudent);
                    exit();
                }
            }
        }
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM score_table WHERE s_id= $idStudent AND subject_id='$subjectID'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update First CA - Teacher Panel</title>
<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background-color: #f4f7fc;
    margin: 0;
    padding: 0;
}
.header {
    background-color: #0057ff;
    color: white;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.header h2 {
    margin: 0;
}
.navbar {
    background-color: white;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    display: flex;
    justify-content: space-around;
    padding: 10px 0;
}
.navbar a {
    text-decoration: none;
    color: #0057ff;
    font-weight: bold;
}
.navbar a:hover {
    text-decoration: underline;
}
.container {
    display: flex;
    justify-content: center;
    margin-top: 40px;
}
.form-card {
    background-color: white;
    width: 400px;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    text-align: center;
}
.form-card h3 {
    color: #0057ff;
}
input[type="number"] {
    width: 80%;
    padding: 10px;
    margin-top: 10px;
    border: 1px solid #0057ff;
    border-radius: 6px;
}
button {
    background-color: #0057ff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    margin-top: 15px;
    width: 85%;
}
button:hover {
    background-color: #0040cc;
}
.footer {
    background-color: #0057ff;
    color: white;
    text-align: center;
    padding: 10px;
    margin-top: 50px;
}
.imit_logo{
    width: 8%;
    height: 8%;
    align-self: center;
}
</style>
</head>
<body>

<div class="header">
    <div>
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    <h2>IMITSSS</h2>
</div>
    <div>Teacher: <strong><?= htmlspecialchars($TName) ?></strong></div>
</div>

<div class="navbar">
    <a href="teachersDashboard.php">Dashboard</a>
    <a href="firstAssignment.php">First Assignment</a>
    <a href="secondAssignment.php">Second Assignment</a>
    <a href="firstTest.php">First CA</a>
    <a href="secondTest.php">Second CA</a>
    <a href="examination.php">Exams</a>
    <a href="subjectPosition.php">View Result</a>
    <a href="teachersLogout.php" style="color:red;">Logout</a>
</div>

<div class="container">
    <div class="form-card">
        <h3>Update First CA</h3>
        <p><strong>Subject:</strong> <?= htmlspecialchars($teacherSubject) ?><br>
        <strong>Class:</strong> <?= htmlspecialchars($teacherClass) ?><br>
        <strong>Term:</strong> <?= htmlspecialchars($currentTerm) ?> | 
        <strong>Year:</strong> <?= htmlspecialchars($currentYear) ?></p>
        <form method="POST" action="updateFirstTest.php?id=<?= $idStudent ?>">
            <label for="firstCA">First CA Score (0 - 10)</label><br>
            <input type="number" id="firstCA" name="firstCA" min="0" max="10" value="<?= htmlspecialchars($user['first_ca']) ?>" required><br><br>
            <button type="submit">Update</button>
        </form>
    </div>
</div>

<div class="footer">
    &copy; <?= date("Y") ?> Starlight Secondary School | Teacher Panel
</div>

</body>
</html>
