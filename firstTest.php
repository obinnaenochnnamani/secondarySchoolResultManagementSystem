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
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>First CA Test</title>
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
        text-align: center;
        padding: 15px 20px;
        font-size: 22px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    .teacher-info {
        background-color: white;
        margin: 20px auto;
        width: 90%;
        max-width: 1000px;
        border-radius: 8px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        padding: 15px 20px;
    }

    .teacher-info h3 {
        color: #0057ff;
        margin-bottom: 10px;
    }

    table {
        border-collapse: collapse;
        width: 90%;
        max-width: 1000px;
        margin: 20px auto 40px auto;
        font-size: 15px;
        background-color: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 10px;
        text-align: center;
        border: 1px solid #ddd;
    }

    th {
        background-color: #0057ff;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f8faff;
    }

    .actions {
        background-color: #0057ff;
        border-radius: 5px;
        padding: 5px 12px;
        color: white;
        text-decoration: none;
        transition: 0.3s ease;
    }

    .actions:hover {
        background-color: white;
        color: #0057ff;
        border: 1px solid #0057ff;
    }

    h2 {
        text-align: center;
        color: #0057ff;
        margin-top: 30px;
    }

    footer {
        text-align: center;
        padding: 15px;
        font-size: 14px;
        color: gray;
        margin-top: 30px;
    }
    .imit_logo{
         width: 6%;
         height: 6%;
         align-self: center;
    }
</style>
</head>
<body>

<header>
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    <span>IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL</span>
</header>

<div class="teacher-info">
    <h3>Welcome, <?= htmlspecialchars($TName) ?></h3>
    <p><strong>Class:</strong> <?= htmlspecialchars($teacherClass) ?> |
       <strong>Subject:</strong> <?= htmlspecialchars($teacherSubject) ?> |
       <strong>Term:</strong> <?= htmlspecialchars($currentTerm) ?> |
       <strong>Session:</strong> <?= htmlspecialchars($currentYear) ?></p>
</div>

<h2>Students Without First CA Score</h2>

<?php
$sql = "SELECT s_id, s_fname, s_sname, s_oname, s_gender
        FROM student_table  
        WHERE s_class='$teacherClass' AND s_exam_session='$currentYear'";
$result = mysqli_query($conn, $sql);
?>

<table>
<tr>
    <th>Surname</th>
    <th>First Name</th>
    <th>Other Name</th>
    <th>Gender</th>
    <th>Action</th>
</tr>
<?php while ($user = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= htmlspecialchars($user['s_fname']) ?></td>
    <td><?= htmlspecialchars($user['s_sname']) ?></td>
    <td><?= htmlspecialchars($user['s_oname']) ?></td>
    <td><?= htmlspecialchars($user['s_gender']) ?></td>
    <td><a href="updateFirstTest.php?id=<?= $user['s_id'] ?>" class="actions">Input Score</a></td>
</tr>
<?php endwhile; ?>
</table>

<h2>Students With First CA Score</h2>

<?php
$sql = "SELECT student_table.s_id, student_table.s_fname, student_table.s_sname, student_table.s_oname, student_table.s_gender, score_table.first_ca 
        FROM student_table 
        INNER JOIN score_table ON student_table.s_id = score_table.s_id 
        WHERE student_table.s_class='$teacherClass' 
        AND student_table.s_exam_session='$currentYear' 
        AND score_table.subject_id='$subjectID'";
$result = mysqli_query($conn, $sql);
?>

<table>
<tr>
    <th>Surname</th>
    <th>First Name</th>
    <th>Other Name</th>
    <th>Gender</th>
    <th>First CA Score</th>
    <th>Action</th>
</tr>
<?php while ($user = mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= htmlspecialchars($user['s_fname']) ?></td>
    <td><?= htmlspecialchars($user['s_sname']) ?></td>
    <td><?= htmlspecialchars($user['s_oname']) ?></td>
    <td><?= htmlspecialchars($user['s_gender']) ?></td>
    <td><?= htmlspecialchars($user['first_ca']) ?></td>
    <td><a href="updateFirstTest.php?id=<?= $user['s_id'] ?>" class="actions">Update</a></td>
</tr>
<?php endwhile; ?>
</table>

<footer>
    &copy; <?= date("Y") ?> Ihechukwu Madubuike Institute of Technology- Staff Secondary School | Teacher Portal
</footer>

</body>
</html>
