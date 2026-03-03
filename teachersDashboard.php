<?php
session_start();

if (!isset($_SESSION['teacherUsername'])) {
    header('Location:teachersLogin.php');
    exit();
}

$TName = $_SESSION['teacherName'];
$subjectNameT = $_SESSION['teacherSubject'];
$classNameT = $_SESSION['teacherClass'];
$currentTermT = $_SESSION['currentTerm'];
$currentYearT = $_SESSION['currentYear'];

include 'connection.php';

// Subject check
$sql = "SELECT * FROM add_subject_table WHERE subject_name ='$subjectNameT' AND class_name='$classNameT'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['subjectID'] = $row['subject_id'];
    }
} else {
    echo 'Subject not available: the admin should add the subject';
    exit();
}

// Class check
$sql = "SELECT * FROM add_class_table WHERE class_name ='$classNameT'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $_SESSION['classID'] = $row['class_id'];
    }
} else {
    echo 'Class not available: the admin should add the class';
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teachers Dashboard</title>
<link rel="stylesheet" href="fontawesome/css/all.min.css">
<style>
body {
    margin: 0;
    padding: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #f7f9fc;
}

/* ====== Banner ====== */
.banner {
    background-color: #0057ff;
    color: #ffffff;
    text-align: center;
    padding: 20px 15px;
    font-size: 20px;
    font-weight: bold;
    letter-spacing: 1px;
}

.imit_logo{
    width: 70px;
    max-width: 100%;
    height: auto;
    margin-bottom: 8px;
}

/* ====== Dashboard Layout ====== */
.dashboardContainer {
    display: flex;
    min-height: 100vh;
}

/* ====== Sidebar ====== */
.adminInfoContainer {
    width: 240px;
    background-color: #0057ff;
    color: white;
    padding: 25px 15px;
    text-align: center;
    flex-shrink: 0;
}

.adminProfile {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    margin: 10px auto;
    object-fit: cover;
}

.adminName {
    font-weight: bold;
    margin: 10px 0;
    font-size: 16px;
}

.hrLine {
    border: 1px solid rgba(255,255,255,0.4);
    margin: 20px 0;
}

.onlineStyle {
    background-color: #00ff88;
    color: #0057ff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}

/* Sidebar Menu */
.adminMenu {
    margin: 10px 0;
    padding: 12px;
    background-color: white;
    border-radius: 6px;
    transition: 0.3s;
}

.adminMenu a {
    text-decoration: none;
    color: #0057ff;
    font-size: 14px;
    font-weight: 500;
    display: block;
}

.adminMenu:hover {
    background-color: #003ec4;
}

.adminMenu:hover a {
    color: white;
}

/* ====== Main Card Area ====== */
.cardContainerD {
    flex: 1;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    padding: 30px;
    background-color: #ffffff;
}

.cardD {
    background-color: #fff;
    border: 1px solid #e5e5e5;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
    border-radius: 10px;
    overflow: hidden;
    text-align: center;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.cardD:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.usersIconContainerD {
    background-color: #0057ff;
    color: white;
    padding: 30px 0;
}

.usersIconD {
    font-size: 36px;
}

.adminCardLinkD {
    display: block;
    padding: 18px;
    text-decoration: none;
    color: #0057ff;
    font-weight: 600;
    font-size: 15px;
}

.adminCardLinkD:hover {
    background-color: #f4f6ff;
}

/* ====== Tablet View ====== */
@media (max-width: 992px) {
    .adminInfoContainer {
        width: 200px;
    }
}

/* ====== Mobile View ====== */
@media (max-width: 768px) {

    .dashboardContainer {
        flex-direction: column;
    }

    .adminInfoContainer {
        width: 100%;
        padding: 20px;
    }

    .cardContainerD {
        padding: 20px;
    }

    .banner {
        font-size: 16px;
    }
}

/* ====== Small Mobile ====== */
@media (max-width: 480px) {
    .banner {
        font-size: 14px;
    }

    .adminName {
        font-size: 14px;
    }

    .adminCardLinkD {
        font-size: 14px;
    }
}
</style>
</head>

<body>

<div class="banner">
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    <span> IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL</span>
</div>

<div class="dashboardContainer">


<!-- <a href="teacherDashboard.php">🏠 Dashboard</a>
        <a href="firstAssignment.php">📘 First Assignment</a>
        <a href="secondAssignment.php">📗 Second Assignment</a>
        <a href="testScore.php">🧾 Test Scores</a>
        <a href="examScore.php">📝 Exam Scores</a>
        <a href="viewClassResult.php">📊 View Results</a>
        <a href="teacherProfile.php">👤 Profile</a>
        <a href="logout.php">🚪 Logout</a> -->

    <!-- Sidebar -->
    <div class="adminInfoContainer">
        <img src="imitss_image/img1.png" alt="Teacher Photo" class="adminProfile">
        <div class="adminName"><?= htmlspecialchars($_SESSION['teacherName']) ?></div>
        <div class="onlineStyle">Online</div>
        <hr class="hrLine">
        <div class="adminMenu"><a href="teachersDashboard.php" class="adminMenu">Dashboard</a></div>
        <!-- <div class="adminMenu"><a href="firstAssignment.php" class="adminMenu">📘 First Assignment</a></div>
        <div class="adminMenu"><a href="secondAssignment.php" class="adminMenu">📗 Second Assignment</a></div>
        <div class="adminMenu"><a href="firstTest.php" class="adminMenu">📘 First CA Test</a></div>
        <div class="adminMenu"><a href="secondTest.php" class="adminMenu">📘 Second CA Test</a></div> -->
        <div class="adminMenu"><a href="examination.php" class="adminMenu">📝 Exam Scores</a></div>
        <div class="adminMenu"><a href="subjectPosition.php" class="adminMenu">📊 View Results</a></div>
        <!-- <div class="adminMenu"><i class="fas fa-sign-out-alt"></i> <a href="teacherslogout.php" class="adminMenu" style="color:white;text-decoration:none;">Logout</a></div> -->
    </div>

    <!-- Main Area -->
    <div class="cardContainerD">

        <!-- <div class="cardD">
            <div class="usersIconContainerD"><i class="fas fa-book"></i></div>
            <a href="firstAssignment.php" class="adminCardLinkD" target="_blank">First Assignment</a>
        </div>

        <div class="cardD">
            <div class="usersIconContainerD"><i class="fas fa-book-reader"></i></div>
            <a href="secondAssignment.php" class="adminCardLinkD" target="_blank">Second Assignment</a>
        </div>

        <div class="cardD">
            <div class="usersIconContainerD"><i class="fas fa-pencil-alt"></i></div>
            <a href="firstTest.php" class="adminCardLinkD" target="_blank">First C.A Test</a>
        </div>

        <div class="cardD">
            <div class="usersIconContainerD"><i class="fas fa-pen"></i></div>
            <a href="secondTest.php" class="adminCardLinkD" target="_blank">Second C.A Test</a>
        </div> -->

        <div class="cardD">
            <div class="usersIconContainerD"><i class="fas fa-file-alt"></i></div>
            <a href="examination.php" class="adminCardLinkD" target="_blank">Examination and Assessment Score</a>
        </div>

        <div class="cardD">
            <div class="usersIconContainerD"><i class="fas fa-list"></i></div>
            <a href="subjectPosition.php" class="adminCardLinkD" target="_blank">Subject Position</a>
        </div>

        <div class="cardD">
            <div class="usersIconContainerD"><i class="fas fa-power-off"></i></div>
            <a href="teacherslogout.php" class="adminCardLinkD" target="_blank">Logout</a>
        </div>

    </div>

</div>

</body>
</html>
