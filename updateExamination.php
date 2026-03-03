<?php
session_start();

if (!isset($_SESSION['teacherUsername'])) {
    header('Location:teachersLogin.php');
    exit();
}
include 'connection.php';

$TName=$_SESSION['teacherName'];
$currentTerm= $_SESSION['currentTerm'];
$currentYear= $_SESSION['currentYear'];
$teacherSubject= $_SESSION['teacherSubject'];
$teacherClass= $_SESSION['teacherClass'];
$subjectID= $_SESSION['subjectID'];
$ClassId= $_SESSION['classID'];

$scoreMessege='';
$idStudent = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstCAscore= mysqli_real_escape_string($conn, $_POST['firstCA']);
    $asmscore= mysqli_real_escape_string($conn, $_POST['asm']);

    $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID AND class_id= $ClassId AND current_year='$currentYear' AND current_term='$currentTerm'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result)>0) {
        $row = mysqli_fetch_assoc($result);
        $sql = "UPDATE score_table SET exams_score= $firstCAscore,second_ca= $asmscore WHERE s_id= $idStudent AND subject_id=$subjectID AND class_id= $ClassId AND current_year='$currentYear' AND current_term='$currentTerm' ";
        if (mysqli_query($conn, $sql)) {
            $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID AND class_id=$ClassId  AND current_year='$currentYear' AND current_term='$currentTerm'";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result)>0) {
                while( $row=mysqli_fetch_assoc($result)){
                    $firstCaScore=$row['first_ca'];
                    $secondCaScore=$row['second_ca'];
                    $firstAssgScore=$row['first_assignment'];
                    $secondAssgScore=$row['second_assignment'];
                    $examScore=$row['exams_score'];
                    $totalScore=$firstCaScore + $secondCaScore + $firstAssgScore + $secondAssgScore + $examScore;

                    $sql = "UPDATE score_table SET score = $totalScore WHERE s_id= $idStudent AND class_id=$ClassId  AND subject_id=$subjectID AND current_year='$currentYear' AND current_term='$currentTerm'";
                    if (mysqli_query($conn, $sql)) {
                        header('Location:updateExaminationProcessor.php?id='.$idStudent);
                        exit();
                    }
                }
            }
        } 
    }

    $sql = "INSERT INTO score_table(s_id, class_id, subject_id, exams_score,current_term, current_year, second_ca ) VALUES($idStudent, $ClassId, $subjectID,$firstCAscore,'$currentTerm','$currentYear', $asmscore)";
    if (mysqli_query($conn, $sql)) {
        $sql = "SELECT * FROM score_table WHERE s_id =$idStudent AND subject_id=$subjectID AND class_id=$ClassId  AND current_year='$currentYear' AND current_term='$currentTerm'";
        $result = mysqli_query($conn, $sql);
        if (mysqli_num_rows($result)>0) {
            while( $row=mysqli_fetch_assoc($result)){
                $firstCaScore=$row['first_ca'];
                $secondCaScore=$row['second_ca'];
                $firstAssgScore=$row['first_assignment'];
                $secondAssgScore=$row['second_assignment'];
                $examScore=$row['exams_score'];
                $totalScore=$firstCaScore+ $secondCaScore + $firstAssgScore + $secondAssgScore + $examScore;

                $sql = "UPDATE score_table SET score = $totalScore WHERE s_id= $idStudent AND subject_id= $subjectID AND class_id=$ClassId AND current_year='$currentYear' AND current_term='$currentTerm' "; 
                if (mysqli_query($conn, $sql)) {
                    header('Location:updateExaminationProcessor.php?id='.$idStudent);
                    exit();
                }
            }
        }
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM score_table WHERE s_id= $idStudent AND subject_id='$subjectID' AND class_id=$ClassId AND current_term='$currentTerm' AND current_year='$currentYear' ";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Examination Score</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
    body {
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f5f7ff;
    }

    /* Header & Mobile Toggle */
    header {
        background-color: #0057ff;
        color: white;
        text-align: center;
        padding: 20px;
        font-size: 18px;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        position: relative;
    }

    .menu-toggle {
        display: none;
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 24px;
        cursor: pointer;
        color: white;
    }

    .container {
        display: flex;
        min-height: 100vh;
    }

    /* Sidebar Styling */
    .sidebar {
        width: 230px;
        background-color: white;
        border-right: 1px solid #ddd;
        padding: 20px;
        box-shadow: 2px 0 5px rgba(0,0,0,0.05);
        transition: 0.3s ease;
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
        margin: 5px 0;
        transition: 0.3s;
        font-size: 15px;
    }

    .sidebar a:hover {
        background-color: #0057ff;
        color: white;
    }

    /* Main Content */
    .main-content {
        flex: 1;
        padding: 20px;
    }

    /* Responsive Mobile Overrides */
    @media (max-width: 768px) {
        .menu-toggle { display: block; }
        .sidebar {
            position: fixed;
            height: 100%;
            left: 0;
            top: 0;
            transform: translateX(-100%);
            width: 260px;
        }
        .sidebar.active { transform: translateX(0); }
        .overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 999;
        }
        .overlay.active { display: block; }
        .form-card { width: 95% !important; padding: 20px !important; }
    }

    /* Form Design */
    .form-card {
        background: white;
        max-width: 500px;
        margin: 20px auto;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        text-align: center;
    }

    .form-card h2 {
        color: #0057ff;
        margin-bottom: 20px;
        font-size: 1.2rem;
    }

    label {
        font-size: 14px;
        color: #333;
        display: block;
        text-align: left;
        margin-bottom: 8px;
        font-weight: 600;
    }

    input[type=number] {
        width: 100%;
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 16px;
        margin-bottom: 20px;
        box-sizing: border-box;
    }

    button {
        background-color: #0057ff;
        color: white;
        padding: 14px 25px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-size: 16px;
        width: 100%;
        transition: 0.3s;
    }

    button:hover {
        background-color: #0044cc;
    }

    .teacher-info {
        text-align: left;
        background-color: white;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 25px;
        box-shadow: 0 0 5px rgba(0,0,0,0.05);
        font-size: 14px;
    }

    .teacher-info strong { color: #0057ff; }
    
    .imit_logo {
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
    IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL
</header>

<div class="container">

    <div class="sidebar" id="sidebar">
        <h3>Teacher Panel</h3>
        <a href="teachersDashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="examination.php" style="background:#0057ff; color:white;"><i class="fa-solid fa-file-lines"></i> Examination & Assessment </a>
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

        <div class="form-card">
            <h2>Update Scores</h2>
              <form method="POST" action="updateExamination.php?id=<?= $idStudent ?>">

              

<label for="firstCA">Assesment Score(0-30 Marks):</label>
<input type="number" id="firstCA" name="asm" min="0" max="30"
value="<?= htmlspecialchars($user['second_ca']) ?>" required>
<label for="firstCA">Examination Score(0-70 Marks):</label>
<input type="number" id="firstCA" name="firstCA" min="0" max="70"
value="<?= htmlspecialchars($user['exams_score']) ?>" required>

<button type="submit">Update Score</button>
</form>
            
        </div>

    </div>
</div>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
        document.getElementById('overlay').classList.toggle('active');
    }

    document.getElementById('overlay').onclick = function() {
        toggleSidebar();
    }
</script>

</body>
</html>