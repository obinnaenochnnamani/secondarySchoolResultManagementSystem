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
        // update existing
        $sql = "UPDATE score_table SET second_assignment= $firstCAscore 
                WHERE s_id= $idStudent AND subject_id=$subjectID";
        mysqli_query($conn, $sql);
    } else {
        // insert new
        $sql = "INSERT INTO score_table(s_id, class_id, subject_id, second_assignment, current_term, current_year)
                VALUES($idStudent, $ClassId, $subjectID, $firstCAscore, '$currentTerm', '$currentYear')";
        mysqli_query($conn, $sql);
    }

    // recalculate total
    $sql = "SELECT * FROM score_table WHERE s_id='$idStudent' AND subject_id='$subjectID'";
    $result = mysqli_query($conn, $sql);
    if ($row = mysqli_fetch_assoc($result)) {
        $totalScore = $row['first_ca'] + $row['second_ca'] + $row['first_assignment'] +
                      $row['second_assignment'] + $row['exams_score'];
        $updateTotal = "UPDATE score_table 
                        SET score = $totalScore 
                        WHERE s_id= $idStudent AND subject_id=$subjectID 
                        AND current_year='$currentYear' AND current_term='$currentTerm'";
        mysqli_query($conn, $updateTotal);
    }

    header('Location:updateSecondAssignmentProcessor.php?id=' . $idStudent);
    exit();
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
<title>Update Second Assignment</title>
<style>
    body {
        font-family: 'Segoe UI', Arial, sans-serif;
        background-color: #f4f8ff;
        margin: 0;
        padding: 0;
    }

    header {
        background-color: #0057ff;
        color: white;
        padding: 15px 20px;
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .teacher-info {
        background-color: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        margin: 20px auto;
        width: 90%;
        max-width: 800px;
        border-radius: 8px;
        padding: 15px 20px;
    }

    .teacher-info h3 {
        color: #0057ff;
        margin: 0 0 10px;
    }

    form {
        background-color: white;
        border-radius: 8px;
        width: 90%;
        max-width: 500px;
        margin: 30px auto;
        padding: 30px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    label {
        display: block;
        font-weight: bold;
        color: #0057ff;
        margin-bottom: 8px;
    }

    input[type="number"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        font-size: 16px;
        margin-bottom: 20px;
    }

    button {
        background-color: #0057ff;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s ease;
        width: 100%;
    }

    button:hover {
        background-color: white;
        color: #0057ff;
        border: 1px solid #0057ff;
    }

    .back-btn {
        display: inline-block;
        text-decoration: none;
        color: #0057ff;
        margin: 10px auto;
        text-align: center;
        display: block;
    }

    .back-btn:hover {
        text-decoration: underline;
    }
    .imit_logo{
        width: 7%;
        height: 7%;
        align-self: center;
    }
</style>
</head>
<body>

<header>
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL
</header>

<div class="teacher-info">
    <h3>Welcome, <?= htmlspecialchars($TName) ?></h3>
    <p><strong>Class:</strong> <?= htmlspecialchars($teacherClass) ?> |
       <strong>Subject:</strong> <?= htmlspecialchars($teacherSubject) ?> |
       <strong>Term:</strong> <?= htmlspecialchars($currentTerm) ?> |
       <strong>Session:</strong> <?= htmlspecialchars($currentYear) ?></p>
</div>

<form method="POST" action="updateSecondAssignment.php?id=<?= $idStudent ?>">
    <label for="firstCA">Second Assignment Score (0 - 5)</label>
    <input type="number" id="firstCA" name="firstCA" min="0" max="5"
           value="<?= htmlspecialchars($user['second_assignment']) ?>" required>

    <button type="submit">Update Score</button>
</form>

<a href="secondAssignment.php" class="back-btn">← Back to Student List</a>

</body>
</html>
