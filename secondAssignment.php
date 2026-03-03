<?php
session_start();

if (!isset($_SESSION['teacherId'])) {
    header('Location: teachersLogin.php');
    exit();
}

$message = '';

$TName = $_SESSION['teacherName'];
$currentTerm = $_SESSION['currentTerm'];
$currentYear = $_SESSION['currentYear'];
$teacherSubject = $_SESSION['teacherSubject'];
$teacherClass = $_SESSION['teacherClass'];
$subjectID = $_SESSION['subjectID'];
$classID = $_SESSION['classID'];

include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Second Assignment</title>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        background-color: #f4f6fa;
        color: #333;
    }

    header {
        background-color: #0057ff;
        color: white;
        padding: 15px;
        text-align: center;
        font-size: 22px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .teacher-panel {
        background-color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .teacher-info {
        font-size: 15px;
        color: #0057ff;
        font-weight: bold;
    }

    .logout a {
        background-color: #0057ff;
        color: white;
        padding: 8px 16px;
        border-radius: 5px;
        text-decoration: none;
    }

    .logout a:hover {
        background-color: #003bb3;
        transition: 0.3s;
    }

    /* TEACHER SIDE PANEL */
    .side-panel {
        background-color: #0057ff;
        color: white;
        width: 220px;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        padding-top: 90px;
        box-shadow: 3px 0 10px rgba(0,0,0,0.1);
    }

    .side-panel h3 {
        text-align: center;
        color: white;
        margin-bottom: 20px;
    }

    .side-panel a {
        display: block;
        color: white;
        padding: 12px 20px;
        text-decoration: none;
        font-weight: 500;
        transition: background 0.3s;
    }

    .side-panel a:hover {
        background-color: white;
        color: #0057ff;
        border-left: 5px solid #0057ff;
    }

    /* CONTENT AREA */
    .content {
        margin-left: 240px;
        padding: 20px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        margin: 20px 0;
        background-color: white;
        border-radius: 6px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 12px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #0057ff;
        color: white;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #eef3ff;
    }

    .actions {
        background-color: #0057ff;
        border-radius: 4px;
        padding: 6px 12px;
        color: white;
        text-decoration: none;
        font-size: 14px;
    }

    .actions:hover {
        background-color: #003bb3;
        transition: 0.3s;
    }

    h2 {
        color: #0057ff;
        margin-top: 25px;
    }
    .imit_logo{
        width: 7%;
        height: 7%;
        margin-top: 7px;
        align-self: center;
    }

</style>
</head>
<body>

<header>
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    <span>IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL</span></header>

<div class="teacher-panel">
    <div class="teacher-info">
        Teacher: <?= htmlspecialchars($TName) ?> |
        Subject: <?= htmlspecialchars($teacherSubject) ?> |
        Class: <?= htmlspecialchars($teacherClass) ?> |
        Term: <?= htmlspecialchars($currentTerm) ?> |
        Year: <?= htmlspecialchars($currentYear) ?>
    </div>
    <div class="logout">
        <a href="teachersLogout.php">Logout</a>
    </div>
</div>

<!-- SIDE NAVIGATION PANEL -->
<div class="side-panel">
<a href="teachersDashboard.php">🏠 Dashboard</a>
        <a href="firstAssignment.php">📘 First Assignment</a>
        <a href="secondAssignment.php">📗 Second Assignment</a>
        <a href="firstTest.php">🧾 First CA Test </a>
        <a href="secondTest.php">🧾 Second CA Test </a>

        <a href="examination.php">📝 Exam Scores</a>
        <a href="subjectPosition.php">📊 View Results</a>
        
        <a href="teachersLogout.php">🚪 Logout</a>
</div>

<!-- MAIN CONTENT -->
<div class="content">
    <h2>Enter Second Assignment Scores</h2>

    <?php
    // Fetch students for input
    $sql = "SELECT s_id, s_fname, s_sname, s_oname, s_gender
            FROM student_table  
            WHERE s_class='$teacherClass' AND s_exam_session='$currentYear'";
    $result = mysqli_query($conn, $sql);
    ?>

    <table>
    <tr>
        <th>SURNAME NAME</th>
        <th>FIRST NAME</th>
        <th>OTHER NAME</th>
        <th>GENDER</th>
        <th>ACTIONS</th>
    </tr>
    <?php while ($user = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= htmlspecialchars($user['s_fname']) ?></td>
        <td><?= htmlspecialchars($user['s_sname']) ?></td>
        <td><?= htmlspecialchars($user['s_oname']) ?></td>
        <td><?= htmlspecialchars($user['s_gender']) ?></td>
        <td>
            <a href="updateSecondAssignment.php?id=<?= $user['s_id'] ?>" class="actions">Input Score</a>
        </td>
    </tr>
    <?php endwhile; ?>
    </table>

    <h2>Recorded Second Assignment Scores</h2>

    <?php
    // Fetch recorded scores
    $sql = "SELECT student_table.s_id, student_table.s_fname, student_table.s_sname, 
            student_table.s_oname, student_table.s_gender, score_table.second_assignment 
            FROM student_table 
            INNER JOIN score_table 
            ON student_table.s_id = score_table.s_id 
            WHERE student_table.s_class='$teacherClass' 
            AND student_table.s_exam_session='$currentYear' 
            AND score_table.subject_id='$subjectID'";
    $result = mysqli_query($conn, $sql);
    ?>

    <table>
    <tr>
        <th>SURNAME NAME</th>
        <th>FIRST NAME</th>
        <th>OTHER NAME</th>
        <th>GENDER</th>
        <th>SECOND ASSIGNMENT SCORE</th>
        <th>ACTIONS</th>
    </tr>
    <?php while ($user = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?= htmlspecialchars($user['s_fname']) ?></td>
        <td><?= htmlspecialchars($user['s_sname']) ?></td>
        <td><?= htmlspecialchars($user['s_oname']) ?></td>
        <td><?= htmlspecialchars($user['s_gender']) ?></td>
        <td><?= htmlspecialchars($user['second_assignment']) ?></td>
        <td>
            <a href="updateSecondAssignment.php?id=<?= $user['s_id'] ?>" class="actions">Update</a>
        </td>
    </tr>
    <?php endwhile; ?>
    </table>
</div>

</body>
</html>
