<?php
session_start();

if (!isset($_SESSION['teacherUsername'])) {
    header('Location:teachersLogin.php');
    exit();
}

$TName = $_SESSION['teacherName'];
$currentTerm = $_SESSION['currentTerm'];
$currentYear = $_SESSION['currentYear'];
$teacherSubject = $_SESSION['teacherSubject'];
$teacherClass = $_SESSION['teacherClass'];
$subjectID = $_SESSION['subjectID'];
$ClassId = $_SESSION['classID'];

include 'connection.php';

// Generate subject positions
$sql_fetch_totals = "SELECT s_id, score FROM score_table WHERE subject_id=$subjectID  AND current_term='$currentTerm' AND current_year='$currentYear'  ORDER BY score DESC";
$result = mysqli_query($conn, $sql_fetch_totals);

if (mysqli_num_rows($result) > 0) {
    $positions = [];
    $rank = 1;
    $prev_total = null;
    $skipped_positions = 0;

    while ($row = mysqli_fetch_assoc($result)) {
        if ($prev_total !== null && $row['score'] < $prev_total) {
            $rank += $skipped_positions + 1;
            $skipped_positions = 0;
        } elseif ($prev_total !== null && $row['score'] == $prev_total) {
            $skipped_positions++;
        }

        $positions[$row['s_id']] = $rank;
        $prev_total = $row['score'];
    }

    foreach ($positions as $id => $position) {
        $sql_update_position = "UPDATE score_table SET subject_position = $position WHERE s_id = $id AND subject_id=$subjectID AND current_term='$currentTerm' AND current_year='$currentYear'";
        mysqli_query($conn, $sql_update_position);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Subject Positions</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f9f9f9;
        margin: 0;
    }

    /* ===== School Banner ===== */
    .banner {
        background-color: #0057ff;
        color: white;
        text-align: center;
        padding: 20px 10px;
        font-size: 24px;
        font-weight: bold;
        letter-spacing: 1px;
    }

    /* ===== Teacher Panel Header ===== */
    .teacher-panel {
        background-color: white;
        color: #0057ff;
        padding: 15px;
        text-align: center;
        font-weight: bold;
        border-bottom: 2px solid #0057ff;
    }

    /* ===== Main Content ===== */
    .content {
        padding: 20px;
    }

    h1 {
        color: #0057ff;
        text-align: center;
        margin-bottom: 20px;
    }

    table {
        border-collapse: collapse;
        width: 100%;
        background: white;
        box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
    }

    th, td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #ddd;
    }

    th {
        background-color: #0057ff;
        color: white;
    }

    tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    tr:hover {
        background-color: #e9f0ff;
    }

    .footer {
        text-align: center;
        padding: 15px;
        margin-top: 25px;
        color: #555;
        font-size: 13px;
    }
    .imit_logo{
        width: 7%;
        height: 7%;
        align-self: center;
    }

</style>
</head>
<body>

<div class="banner">
    <img src="imitss_image/IMIT_logo.png" class="imit_logo"><br>
    IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL
</div>

<div class="teacher-panel">
    TEACHER PANEL – Welcome, <?php echo htmlspecialchars($TName); ?> |
    Subject: <?php echo htmlspecialchars($teacherSubject); ?> |
    Class: <?php echo htmlspecialchars($teacherClass); ?> |
    Term: <?php echo htmlspecialchars($currentTerm); ?> |
    Year: <?php echo htmlspecialchars($currentYear); ?>
</div>

<div class="content">
    <h1>Subject Result Positions</h1>

    <table>
        <tr>
            <th>STUDENT ID</th>
            <th>FIRST NAME</th>
            <th>SURNAME</th>
            <th>OTHER NAME</th>
            <th>GENDER</th>
            <!-- <th>1ST ASSIGNMENT</th>
            <th>2ND ASSIGNMENT</th>
            <th>1ST CA</th> -->
            <th>ASSESSMENT</th>
            <th>EXAMS</th>
            <th>TOTAL</th>
            <th>GRADE</th>
            <th>TERM</th>
            <th>SESSION</th>
            <th>POSITION</th>
        </tr>

        <?php
        $sql_display = "SELECT student_table.s_id,student_table.s_fname,student_table.s_sname,student_table.s_oname,student_table.s_gender,score_table.first_assignment,score_table.second_assignment,score_table.first_ca,score_table.second_ca,score_table.exams_score,score_table.subject_position,score_table.current_term,score_table.current_year,score_table.score
        FROM student_table INNER JOIN  score_table ON student_table.s_id= score_table.s_id 
        WHERE student_table.s_class='$teacherClass' 
        AND student_table.s_exam_session='$currentYear' 
        AND score_table.subject_id='$subjectID' 
        ORDER BY score_table.score DESC, score_table.s_id ASC";

        $display_result = mysqli_query($conn, $sql_display);

        if (mysqli_num_rows($display_result) > 0) {
            while ($row = mysqli_fetch_assoc($display_result)) {
                if ($row['score'] < 30) $grade = 'F';
                elseif ($row['score'] <= 39) $grade = 'E';
                elseif ($row['score'] <= 49) $grade = 'D';
                elseif ($row['score'] <= 59) $grade = 'C';
                elseif ($row['score'] <= 69) $grade = 'B';
                else $grade = 'A';

                echo "<tr>
                    <td>{$row['s_id']}</td>
                    <td>{$row['s_fname']}</td>
                    <td>{$row['s_sname']}</td>
                    <td>{$row['s_oname']}</td>
                    <td>{$row['s_gender']}</td>
                
                    <td>{$row['second_ca']}</td>
                    <td>{$row['exams_score']}</td>
                    <td>{$row['score']}</td>
                    <td>{$grade}</td>
                    <td>{$row['current_term']}</td>
                    <td>{$row['current_year']}</td>
                    <td>{$row['subject_position']}</td>
                </tr>";
            }
        } else {
            echo "<tr><td colspan='15'>No records found</td></tr>";
        }

        mysqli_close($conn);
        ?>
    </table>
</div>

<div class="footer">
    &copy; <?php echo date("Y"); ?> IMITSSS Secondary School | Powered by the Result Management System
</div>

</body>
</html>
