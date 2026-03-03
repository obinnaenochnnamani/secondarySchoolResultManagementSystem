<?php
session_start();

if (!isset($_SESSION['teacherId'])) {
    header('Location: teachersLogin.php');
    exit();
}

$message='';

$TName=$_SESSION['teacherName'];
$currentTerm= $_SESSION['currentTerm'];
$currentYear= $_SESSION['currentYear'];
$teacherSubject= $_SESSION['teacherSubject'];
$teacherClass= $_SESSION['teacherClass'];
$subjectID= $_SESSION['subjectID'];

include 'connection.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Examination | Teacher Panel</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f9f9f9;
    }

    /* Banner */
    header {
        background-color: #0057ff;
        color: white;
        padding: 20px;
        text-align: center;
        font-size: 18px; /* Slightly smaller for mobile */
        font-weight: bold;
        letter-spacing: 1px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        position: relative;
    }

    /* Mobile Toggle Button */
    .menu-toggle {
        display: none; /* Hidden on desktop */
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 24px;
        cursor: pointer;
        color: white;
    }

    /* Layout */
    .container {
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar Base Styling */
    .sidebar {
        width: 250px;
        background-color: white;
        border-right: 1px solid #ddd;
        padding: 20px;
        box-shadow: 2px 0 5px rgba(0,0,0,0.05);
        transition: transform 0.3s ease;
        z-index: 1000;
    }

    .sidebar h3 {
        color: #0057ff;
        text-align: center;
        margin-bottom: 20px;
    }

    .sidebar a {
        display: block;
        color: #333;
        padding: 12px 15px;
        text-decoration: none;
        border-radius: 8px;
        margin: 8px 0;
        transition: all 0.3s;
        font-size: 15px;
    }

    .sidebar a:hover {
        background-color: #0057ff;
        color: white;
    }

    .main-content {
        flex: 1;
        padding: 20px;
        overflow-x: auto; /* Ensures tables don't break layout */
    }

    /* RESPONSIVE UPDATES */
    @media (max-width: 768px) {
        .menu-toggle {
            display: block; /* Show toggle on mobile */
        }

        .sidebar {
            position: fixed;
            height: 100%;
            left: 0;
            top: 0;
            transform: translateX(-100%); /* Hide off-screen */
            width: 260px;
        }

        .sidebar.active {
            transform: translateX(0); /* Slide in */
        }

        /* Overlay when sidebar is open */
        .overlay {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        .overlay.active { display: block; }
        
        header span { font-size: 14px; display: block; margin-top: 10px; }
        .imit_logo { width: 40px !important; }
    }

    /* Tables & UI Components */
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 25px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 0 8px rgba(0,0,0,0.1);
    }

    th, td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: center;
        font-size: 13px;
    }

    th {
        background-color: #0057ff;
        color: white;
        text-transform: uppercase;
    }

    .actions {
        background-color: #0057ff;
        color: white;
        border-radius: 6px;
        padding: 6px 12px;
        text-decoration: none;
        white-space: nowrap;
    }

    .teacher-info {
        margin-bottom: 20px;
        background-color: white;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 0 5px rgba(0,0,0,0.05);
    }

    .imit_logo{
        width: 60px;
        height: auto;
    }
</style>
</head>
<body>

<div class="overlay" id="overlay"></div>

<header>
    <div class="menu-toggle" onclick="toggleSidebar()">
        <i class="fa-solid fa-bars"></i>
    </div>
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    <span> IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL</span>
</header>

<div class="container">

    <div class="sidebar" id="sidebar">
        <h3>Teacher Panel</h3>
        <a href="teachersDashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="examination.php" style="background:#0057ff; color:white;"><i class="fa-solid fa-file-lines"></i> Examination & Assessment</a>
        <a href="teachersLogout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">

        <div class="teacher-info">
            <p><strong>Teacher:</strong> <?= htmlspecialchars($TName) ?></p>
            <p><strong>Subject:</strong> <?= htmlspecialchars($teacherSubject) ?></p>
            <p><strong>Class:</strong> <?= htmlspecialchars($teacherClass) ?></p>
            <p><strong>Term:</strong> <?= htmlspecialchars($currentTerm) ?></p>
            <p><strong>Session:</strong> <?= htmlspecialchars($currentYear) ?></p>
        </div>

        <?php
        $sql = "SELECT s_id, s_fname,s_sname,s_oname, s_gender
        FROM student_table  WHERE s_class='$teacherClass' AND s_exam_session='$currentYear' AND s_term='$currentTerm' ";
        $result = mysqli_query($conn, $sql);
        ?>

        <h2 style="color:#0057ff;">Enter Examination Scores</h2>
        <div style="overflow-x:auto;">
            <table>
                <tr>
                    <th>SURNAME</th>
                    <th>FIRST NAME</th>
                    <th>GENDER</th>
                    <th>ACTIONS</th>
                </tr>
                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($user['s_fname']) ?></td>
                    <td><?= htmlspecialchars($user['s_sname']) ?></td>
                    <td><?= htmlspecialchars($user['s_gender']) ?></td>
                    <td>
                        <a href="updateExamination.php?id=<?= $user['s_id'] ?>" class="actions">Input</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

        <?php
        $sql = "SELECT student_table.s_id,student_table.s_fname,student_table.s_sname,student_table.s_oname,student_table.s_gender,score_table.exams_score,score_table.second_ca
        FROM student_table INNER JOIN  score_table ON student_table.s_id= score_table.s_id 
        WHERE student_table.s_class='$teacherClass' AND student_table.s_exam_session='$currentYear' AND score_table.subject_id=$subjectID AND student_table.s_term='$currentTerm'";
        $result = mysqli_query($conn, $sql);
        ?>

        <h2 style="color:#0057ff; margin-top:40px;">Recorded Scores</h2>
        <div style="overflow-x:auto;">
            <table>
                <tr>
                    <th>NAME</th>
                    <th>ASSESSMENT</th>
                    <th>EXAMS</th>
                    <th>ACTIONS</th>
                </tr>
                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($user['s_fname']) ?> <?= htmlspecialchars($user['s_sname']) ?></td>
                    <td><?= htmlspecialchars($user['second_ca']) ?></td>
                    <td><?= htmlspecialchars($user['exams_score']) ?></td>
                    <td><a href="updateExamination.php?id=<?= $user['s_id'] ?>" class="actions">Update</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>

    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }

    // Close sidebar when clicking overlay
    document.getElementById('overlay').onclick = function() {
        toggleSidebar();
    }
</script>

</body>
</html>