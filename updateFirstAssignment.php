<?php
session_start();

if (!isset($_SESSION['teacherUsername'])) {
    header('Location: teachersLogin.php');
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
$scoreMessage = '';

// Fetch the current score (if exists)
$sql = "SELECT * FROM score_table WHERE s_id = $idStudent AND subject_id = $subjectID";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

// Process score submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstCAscore = mysqli_real_escape_string($conn, $_POST['firstCA']);

    // Check if student already has a record for this subject
    $check = "SELECT * FROM score_table WHERE s_id = $idStudent AND subject_id = $subjectID";
    $checkResult = mysqli_query($conn, $check);

    if (mysqli_num_rows($checkResult) > 0) {
        // Update existing record
        $update = "UPDATE score_table 
                   SET first_assignment = $firstCAscore 
                   WHERE s_id = $idStudent AND subject_id = $subjectID";
        mysqli_query($conn, $update);
    } else {
        // Insert new record
        $insert = "INSERT INTO score_table(s_id, class_id, subject_id, first_assignment, current_term, current_year) 
                   VALUES($idStudent, $ClassId, $subjectID, $firstCAscore, '$currentTerm', '$currentYear')";
        mysqli_query($conn, $insert);
    }

    // Recalculate total score
    $calc = "SELECT * FROM score_table WHERE s_id = $idStudent AND subject_id = $subjectID";
    $res = mysqli_query($conn, $calc);
    if ($row = mysqli_fetch_assoc($res)) {
        $totalScore = $row['first_ca'] + $row['second_ca'] + $row['first_assignment'] + $row['second_assignment'] + $row['exams_score'];
        $updateTotal = "UPDATE score_table 
                        SET score = $totalScore 
                        WHERE s_id = $idStudent AND subject_id = $subjectID";
        mysqli_query($conn, $updateTotal);
    }

    header("Location: firstAssignment.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update First Assignment | Teacher Panel</title>
<style>
    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background-color: #f4f6ff;
    }
    .banner {
        background-color: #0057ff;
        color: white;
        text-align: center;
        padding: 20px;
        font-size: 1.6em;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    .container {
        display: flex;
        min-height: 100vh;
    }
    .sidebar {
        width: 230px;
        background-color: #0057ff;
        color: white;
        padding-top: 30px;
        display: flex;
        flex-direction: column;
    }
    .sidebar h2 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 1.2em;
        border-bottom: 1px solid rgba(255,255,255,0.3);
        padding-bottom: 10px;
    }
    .sidebar a {
        color: white;
        text-decoration: none;
        padding: 12px 20px;
        display: block;
        font-size: 0.95em;
        transition: 0.3s;
    }
    .sidebar a:hover {
        background-color: white;
        color: #0057ff;
        font-weight: 600;
    }
    .main {
        flex: 1;
        padding: 40px;
        background-color: #f9fbff;
    }
    .info {
        background-color: white;
        border-left: 5px solid #0057ff;
        padding: 10px 20px;
        margin-bottom: 25px;
        font-size: 1.05em;
        color: #333;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
    }
    .form-box {
        background-color: white;
        width: 450px;
        margin: 40px auto;
        padding: 25px 40px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        text-align: center;
    }
    .form-box h2 {
        color: #0057ff;
        margin-bottom: 20px;
    }
    label {
        display: block;
        text-align: left;
        color: #333;
        font-weight: 600;
        margin-top: 15px;
    }
    input[type="number"] {
        width: 100%;
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-top: 5px;
        font-size: 1em;
    }
    button {
        background-color: #0057ff;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 10px 25px;
        margin-top: 25px;
        cursor: pointer;
        font-size: 1em;
    }
    button:hover {
        background-color: white;
        color: #0057ff;
        border: 1px solid #0057ff;
        transition: 0.3s;
    }
    .back-link {
        display: block;
        margin-top: 20px;
        text-decoration: none;
        color: #0057ff;
        font-weight: bold;
    }
    .back-link:hover {
        text-decoration: underline;
    }
    .imit_logo{
        width: 8%;
        height: 8%;
        align-self: center;
    }
</style>
</head>
<body>

<div class="banner">
<img src="imitss_image/IMIT_logo.png" class="imit_logo"> <br>   
IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY- STAFF SECONDARY SCHOOL</div>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Teacher Panel</h2>
        <a href="teachersDashboard.php">🏠 Dashboard</a>
        <a href="firstAssignment.php">📘 First Assignment Score</a>
        <a href="secondAssignment.php">📗 Second Assignment Score</a>
        <a href="firstTest.php">🧾 1st Test Scores</a>
        <a href="secondTest.php">🧾 2nd Test Scores</a>
        <a href="examination.php">📝 Exam Scores</a>
        <a href="subjectPosition.php">📊 View Results</a>
        
        <a href="lteachersLogout.php">🚪 Logout</a>
    </div>

    <!-- Main Content -->
    <div class="main">
        <div class="info">
            <strong>Teacher:</strong> <?= htmlspecialchars($TName) ?> |
            <strong>Subject:</strong> <?= htmlspecialchars($teacherSubject) ?> |
            <strong>Class:</strong> <?= htmlspecialchars($teacherClass) ?> |
            <strong>Term:</strong> <?= htmlspecialchars($currentTerm) ?> |
            <strong>Session:</strong> <?= htmlspecialchars($currentYear) ?>
        </div>

        <div class="form-box">
            <h2>Enter First Assignment Score</h2>
            <form method="POST" action="updateFirstAssignment.php?id=<?= $idStudent ?>">
                <label for="firstCA">First Assignment Score (0 - 5)</label>
                <input type="number" id="firstCA" name="firstCA" min="0" max="5" 
                       value="<?= htmlspecialchars($user['first_assignment'] ) ?>" required>

                <button type="submit">Save Score</button>
            </form>

            <a href="firstAssignment.php" class="back-link">← Back to Student List</a>
        </div>
    </div>
</div>

</body>
</html>
