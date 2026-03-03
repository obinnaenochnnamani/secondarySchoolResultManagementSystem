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
$ClassId = $_SESSION['classID'];

include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Second CA Test - Teacher Panel</title>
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
.section {
    margin: 30px auto;
    width: 95%;
    background-color: white;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.section h3 {
    color: #0057ff;
    margin-bottom: 10px;
}
table {
    border-collapse: collapse;
    width: 100%;
    font-size: 15px;
    margin-top: 15px;
}
table, th, td {
    border: 1px solid #ccc;
}
th, td {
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
.actions {
    background-color: #0057ff;
    color: white;
    padding: 6px 12px;
    border-radius: 5px;
    text-decoration: none;
    transition: 0.3s;
}
.actions:hover {
    background-color: white;
    color: #0057ff;
    border: 1px solid #0057ff;
}
.footer {
    background-color: #0057ff;
    color: white;
    text-align: center;
    padding: 10px;
    margin-top: 50px;
}
.teacher-info {
    background-color: #eaf0ff;
    padding: 10px 20px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 15px;
}
.teacher-info strong {
    color: #0057ff;
}
.imit_logo{
    width: 10%;
    height: 10%;
    
}
.logo{
    align-content: center;
}
</style>
</head>
<body>

<!-- Header -->
<div class="header">
    <div class="logo">
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    <h2>IMITSSS</h2>
</div>
    <div>Teacher: <strong><?= htmlspecialchars($TName) ?></strong></div>
</div>

<!-- Navbar -->
<div class="navbar">
    <a href="teachersDashboard.php">Dashboard</a>
    <a href="firstAssignment.php">First Assignment</a>
    <a href="secondAssignment.php">Second Assignment</a>
    <a href="firstTest.php">First CA Test</a>
    <a href="secondTest.php">Second CA Test</a>
    <a href="examination.php">Exams Score</a>
    <a href="subjectPosition.php">View Result</a>
    
    <a href="Teacherslogout.php" style="color:red;">Logout</a>
</div>

<!-- Teacher Info -->
<div class="section">
    <div class="teacher-info">
        <strong>Subject:</strong> <?= htmlspecialchars($teacherSubject) ?> |
        <strong>Class:</strong> <?= htmlspecialchars($teacherClass) ?> |
        <strong>Term:</strong> <?= htmlspecialchars($currentTerm) ?> |
        <strong>Year:</strong> <?= htmlspecialchars($currentYear) ?>
    </div>
</div>

<!-- Student List (Input Second CA) -->
<div class="section">
    <h3>Student List - Input Second CA</h3>
    <?php
    $sql = "SELECT s_id, s_fname, s_sname, s_oname, s_gender
            FROM student_table 
            WHERE s_class='$teacherClass' AND s_exam_session='$currentYear'";
    $result = mysqli_query($conn, $sql);
    ?>
    <table>
        <tr>
            <th>SURNAME</th>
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
                <a href="updateSecondCA.php?id=<?= $user['s_id'] ?>" class="actions">Input Score</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Students with Scores -->
<div class="section">
    <h3>Students with Recorded Second CA Scores</h3>
    <?php
    $sql = "SELECT student_table.s_id, student_table.s_fname, student_table.s_sname, student_table.s_oname, student_table.s_gender, score_table.second_ca 
            FROM student_table 
            INNER JOIN score_table ON student_table.s_id = score_table.s_id 
            WHERE student_table.s_class='$teacherClass' 
            AND student_table.s_exam_session='$currentYear' 
            AND score_table.subject_id='$subjectID'";
    $result = mysqli_query($conn, $sql);
    ?>
    <table>
        <tr>
            <th>SURNAME</th>
            <th>FIRST NAME</th>
            <th>OTHER NAME</th>
            <th>GENDER</th>
            <th>SECOND CA SCORE</th>
            <th>ACTIONS</th>
        </tr>
        <?php while ($user = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?= htmlspecialchars($user['s_fname']) ?></td>
            <td><?= htmlspecialchars($user['s_sname']) ?></td>
            <td><?= htmlspecialchars($user['s_oname']) ?></td>
            <td><?= htmlspecialchars($user['s_gender']) ?></td>
            <td><?= htmlspecialchars($user['second_ca']) ?></td>
            <td>
                <a href="updateSecondCA.php?id=<?= $user['s_id'] ?>" class="actions">Update</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<!-- Footer -->
<div class="footer">
    &copy; <?= date("Y") ?> Ihechukwu Madubuike Institute of Technology - Staff Secondary School | Teacher Panel
</div>

</body>
</html>
