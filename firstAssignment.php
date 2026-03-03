<?php
session_start();

if (!isset($_SESSION['teacherId'])) {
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
$classID = $_SESSION['classID'];

// Get students for the class
$studentsQuery = "SELECT s_id, s_fname, s_sname, s_oname, s_gender 
                  FROM student_table 
                  WHERE s_class='$teacherClass' AND s_exam_session='$currentYear'";
$studentsResult = mysqli_query($conn, $studentsQuery);

// Get already recorded scores
$scoresQuery = "SELECT student_table.s_id, student_table.s_fname, student_table.s_sname, student_table.s_oname, student_table.s_gender, score_table.first_assignment 
                FROM student_table 
                INNER JOIN score_table 
                ON student_table.s_id = score_table.s_id 
                WHERE student_table.s_class='$teacherClass' 
                AND student_table.s_exam_session='$currentYear' 
                AND score_table.subject_id='$subjectID'";
$scoresResult = mysqli_query($conn, $scoresQuery);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Panel | First Assignment</title>
<style>
    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background-color: #f4f6ff;
    }
    /* Banner */
    .banner {
        background-color: #0057ff;
        color: white;
        text-align: center;
        padding: 20px;
        font-size: 1.8em;
        font-weight: bold;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    /* Layout */
    .container {
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar (Teacher Panel) */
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

    /* Main content */
    .main {
        flex: 1;
        padding: 20px 30px;
        overflow-y: auto;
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

    h2 {
        color: #0057ff;
        margin-top: 20px;
        text-align: center;
    }

    table {
        border-collapse: collapse;
        width: 95%;
        margin: 20px auto 50px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        background-color: white;
    }

    th, td {
        border: 1px solid #ccc;
        padding: 10px;
        text-align: center;
    }

    th {
        background-color: #0057ff;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    tr:hover {
        background-color: #e9f0ff;
    }

    .actions {
        background-color: #0057ff;
        color: white;
        border: none;
        padding: 6px 14px;
        border-radius: 4px;
        cursor: pointer;
        text-decoration: none;
        font-weight: 500;
    }

    .actions:hover {
        background-color: white;
        color: #0057ff;
        border: 1px solid #0057ff;
        transition: all 0.3s ease;
    }

    footer {
        text-align: center;
        font-size: 0.85em;
        color: #666;
        padding: 15px;
    }
    .imit_logo{
    width: 5%;
    height: 5%;
    margin-top: 8px;
    align-self: center;
}
</style>
</head>
<body>

<div class="banner"> 
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    IHECHUKWU MADUBUIKE INSTITUTE 0F TECHNOLOGY - STAFF SECONDARY SCHOOL </div>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Teacher Panel</h2>
        <a href="teachersDashboard.php">🏠 Dashboard</a>
        <a href="firstAssignment.php">📘 First Assignment</a>
        <a href="secondAssignment.php">📗 Second Assignment</a>
        <a href="firstTest.php">🧾 First CA Test </a>
        <a href="secondTest.php">🧾 Second CA Test </a>

        <a href="examination.php">📝 Exam Scores</a>
        <a href="subjectPosition.php">📊 View Results</a>
        
        <a href="teachersLogout.php">🚪 Logout</a>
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

        <h2>Student List (Input First Assignment Scores)</h2>
        <table>
            <tr>
                <th>Surname</th>
                <th>First Name</th>
                <th>Other Name</th>
                <th>Gender</th>
                <th>Action</th>
            </tr>
            <?php while ($student = mysqli_fetch_assoc($studentsResult)): ?>
            <tr>
                <td><?= htmlspecialchars($student['s_fname']) ?></td>
                <td><?= htmlspecialchars($student['s_sname']) ?></td>
                <td><?= htmlspecialchars($student['s_oname']) ?></td>
                <td><?= htmlspecialchars($student['s_gender']) ?></td>
                <td>
                    <a href="updateFirstAssignment.php?id=<?= $student['s_id'] ?>" class="actions">Input Score</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <h2>Recorded First Assignment Scores</h2>
        <table>
            <tr>
                <th>Surname</th>
                <th>First Name</th>
                <th>Other Name</th>
                <th>Gender</th>
                <th>First Assignment Score</th>
                <th>Action</th>
            </tr>
            <?php while ($record = mysqli_fetch_assoc($scoresResult)): ?>
            <tr>
                <td><?= htmlspecialchars($record['s_fname']) ?></td>
                <td><?= htmlspecialchars($record['s_sname']) ?></td>
                <td><?= htmlspecialchars($record['s_oname']) ?></td>
                <td><?= htmlspecialchars($record['s_gender']) ?></td>
                <td><?= htmlspecialchars($record['first_assignment']) ?></td>
                <td>
                    <a href="updateFirstAssignment.php?id=<?= $record['s_id'] ?>" class="actions">Update</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <footer>© <?= date("Y") ?> Ihechukwu Madubuike Institute of Technology- Staff Secondary School | Teacher Panel</footer>
    </div>
</div>

</body>
</html>
