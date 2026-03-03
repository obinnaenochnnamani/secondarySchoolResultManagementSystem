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
$scoreMessege = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstCAscore = mysqli_real_escape_string($conn, $_POST['firstCA']);

    $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $sql = "UPDATE score_table SET second_ca= $firstCAscore WHERE s_id= $idStudent AND subject_id=$subjectID";
        if (mysqli_query($conn, $sql)) {
            $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID";
            $result = mysqli_query($conn,  $sql);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $totalScore = $row['first_ca'] + $row['second_ca'] + $row['first_assignment'] + $row['second_assignment'] + $row['exams_score'];
                    $sql = "UPDATE score_table SET score = $totalScore WHERE s_id= $idStudent AND subject_id=$subjectID AND current_year='$currentYear' AND current_term='$currentTerm'";
                    if (mysqli_query($conn, $sql)) {
                        header('Location:updateSecondCAProcessor.php?id=' . $idStudent);
                        exit();
                    }
                }
            }
        }
    } else {
        $sql = "INSERT INTO score_table(s_id, class_id, subject_id, second_ca,current_term, current_year ) 
                VALUES($idStudent, $ClassId, $subjectID,$firstCAscore,'$currentTerm','$currentYear')";
        if (mysqli_query($conn, $sql)) {
            $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $totalScore = $row['first_ca'] + $row['second_ca'] + $row['first_assignment'] + $row['second_assignment'] + $row['exams_score'];
                    $sql = "UPDATE score_table SET score = $totalScore WHERE s_id= $idStudent AND subject_id= $subjectID AND current_year='$currentYear' AND current_term='$currentTerm'";
                    if (mysqli_query($conn, $sql)) {
                        header('Location:updateSecondCAProcessor.php?id=' . $idStudent);
                        exit();
                    }
                }
            }
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }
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
<title>Update Second CA | Teacher Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        font-family: "Segoe UI", sans-serif;
        background-color: #f5f7fb;
        margin: 0;
        padding: 0;
    }

    .top-banner {
        background-color: #0057ff;
        color: white;
        text-align: center;
        padding: 15px 0;
        font-size: 1.2rem;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .teacher-panel {
        background-color: #ffffff;
        padding: 10px 25px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
    }

    .teacher-panel .info {
        color: #333;
        font-weight: 500;
    }

    .teacher-panel .info span {
        color: #0057ff;
    }

    .teacher-panel .logout {
        background: #0057ff;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
    }

    .form-container {
        background: white;
        width: 40%;
        margin: 50px auto;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }

    h2 {
        color: #0057ff;
        text-align: center;
    }

    label {
        display: block;
        margin-top: 15px;
        color: #333;
        font-weight: 600;
    }

    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        margin-top: 5px;
    }

    button {
        background-color: #0057ff;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 10px 20px;
        width: 100%;
        cursor: pointer;
        margin-top: 20px;
        font-size: 1rem;
    }

    button:hover {
        background-color: #0045d1;
        transition: 0.3s ease;
    }
    .imit_logo{
        width: 7%;
        height: 7%;
    }
</style>
</head>
<body>

<div class="top-banner">
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"> <br>
    IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL
</div>

<div class="teacher-panel">
    <div class="info">
        <i class="fa-solid fa-user"></i> <span><?= htmlspecialchars($TName) ?></span> |
        Subject: <span><?= htmlspecialchars($teacherSubject) ?></span> |
        Class: <span><?= htmlspecialchars($teacherClass) ?></span> |
        Term: <span><?= htmlspecialchars($currentTerm) ?></span> |
        Year: <span><?= htmlspecialchars($currentYear) ?></span>
    </div>
    <form action="logout.php" method="POST">
        <button class="teachersLogout"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
    </form>
</div>

<div class="form-container">
    <h2><i class="fa-solid fa-pen-to-square"></i> Update Second CA Test</h2>
    <form method="POST" action="updateSecondCA.php?id=<?= $idStudent ?>">
        <label for="firstCA">Second CA Score (0 - 10):</label>
        <input type="number" id="firstCA" name="firstCA" min="0" max="10"
               value="<?= htmlspecialchars($user['second_ca']) ?>" required>
        <button type="submit"><i class="fa-solid fa-upload"></i> Update</button>
    </form>
</div>

</body>
</html>
