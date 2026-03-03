<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Result</title>

<style>
body {
    font-family: "Segoe UI", Arial, sans-serif;
    background: #eef3ff;
    margin: 0;
    padding: 0;
}

/* ===================== SCHOOL BANNER ===================== */
.schoolHeader {
    background: #0057ff;
    color: white;
    padding: 20px 10px;
    display: flex;
    align-items: center;
    gap: 15px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.15);
}

.schoolHeader img {
    width: 60px;
    height: 60px;
}

.schoolHeader h1 {
    margin: 0;
    font-size: 26px;
    font-weight: 700;
    letter-spacing: 1px;
}

/* ===================== MAIN CONTAINER ===================== */
.reportCardContainer {
    background: #ffffff;
    border-radius: 12px;
    padding: 25px;
    margin: 25px auto;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-width: 900px;
}

/* ===================== TITLE ===================== */
.topStyle {
    background: #0057ff;
    color: white;
    text-align: center;
    padding: 15px;
    font-size: 24px;
    border-radius: 8px;
    margin-bottom: 15px;
}

/* ===================== INFO BOX ===================== */
.studentInfo, .schoolBanner {
    background-color: #f4f7ff;
    padding: 15px;
    border-left: 5px solid #0057ff;
    border-radius: 8px;
    margin-bottom: 20px;
    line-height: 1.7;
}

/* ===================== TABLE ===================== */
table {
    border-collapse: collapse;
    width: 100%;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 30px;
    font-size: 14px;
}

table th {
    background: #0057ff;
    color: white;
    padding: 12px;
}

table td {
    padding: 12px;
}

table tr:nth-child(even) {
    background: #f5f7ff;
}

table tr:hover {
    background: #e1e8ff;
}

/* ===================== BUTTON ===================== */
.printButton {
    display: block;
    margin: 25px auto;
    padding: 12px 25px;
    background-color: #0057ff;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.printButton:hover {
    background-color: #003bbd;
}

/* ===================== BAR CHART ===================== */
.barChartContainer {
    margin-top: 30px;
    width: 100%;
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.05);
}

.bar {
    height: 25px;
    margin-bottom: 10px;
    background-color: #0057ff;
    text-align: right;
    color: white;
    padding-right: 10px;
    border-radius: 4px;
}

.barLabel {
    font-weight: bold;
    margin-bottom: 5px;
}

/* ===================== PRINT MODE ===================== */
@media print {
    .printButton  { display: none; }
    body { background: white; padding: 0; }
    .reportCardContainer { box-shadow: none; margin: 0; }
}
</style>
</head>

<body>

<!-- ===================== SCHOOL BANNER ===================== -->
<div class="schoolHeader">
    <img src="imitss_image/IMIT_logo.png" alt="School Logo">
    <h1>Ihechukwu Madubuike Institute of Technology Staff Secondary School</h1>
</div>

<?php
$currentTermT = $_SESSION['currentTerm'];
$currentYearT = $_SESSION['currentYear'];
$studentID = $_GET['id'];
include 'connection.php';

// Fetch student info
$sql = "SELECT * FROM student_table WHERE s_id = $studentID";
$result = mysqli_query($conn, $sql);
$student = mysqli_fetch_assoc($result);

echo "<div class='reportCardContainer'>
        <div class='topStyle'>STUDENT RESULT</div>
        <div class='studentInfo'>
            <p><strong>Name:</strong> {$student['s_sname']} {$student['s_fname']} {$student['s_oname']}</p>
            <p><strong>Gender:</strong> {$student['s_gender']} | <strong>Class:</strong> {$student['s_class']}</p>
            <p><strong>StudentID:</strong> {$student['s_id']}</p>
            <p><strong>Term:</strong> $currentTermT | <strong>Session:</strong> $currentYearT</p>
        </div>";

// Fetch class position
$sql = "SELECT * FROM positioning WHERE s_id = $studentID AND current_term='$currentTermT' AND current_year='$currentYearT'";
$result = mysqli_query($conn, $sql);
$position = mysqli_fetch_assoc($result);

echo "<div class='schoolBanner'>
        <p><strong>Class Position:</strong> {$position['class_position']}</p>
        <p><strong>Class Average:</strong> {$position['average_score']}%</p>
      </div>";

// Fetch subjects and scores
$sql = "SELECT add_subject_table.subject_name, score_table.score, score_table.subject_position
        FROM add_subject_table 
        INNER JOIN score_table ON add_subject_table.subject_id = score_table.subject_id
        WHERE score_table.s_id = $studentID
        AND score_table.current_year='$currentYearT' 
        AND score_table.current_term='$currentTermT'";
$result = mysqli_query($conn, $sql);

$subjects = [];
$scores = [];

echo "<table>
        <tr>
        <th>Subject</th>
        <th>Score</th>
        <th>Grade</th>
        <th>Position</th>
        <th>Remark</th>
        </tr>";

while ($row = mysqli_fetch_assoc($result)) {
    $subjects[] = $row['subject_name'];
    $scores[] = $row['score'];

    // Determine grade
    if ($row['score'] < 30) {
        $grade = 'F';
        $remark = 'Very Poor – Needs Serious Improvement';
    } elseif ($row['score'] <= 39) {
        $grade = 'E';
        $remark = 'Poor – Work Harder';
    } elseif ($row['score'] <= 49) {
        $grade = 'D';
        $remark = 'Fair – You Can Do Better';
    } elseif ($row['score'] <= 59) {
        $grade = 'C';
        $remark = 'Good – Keep It Up';
    } elseif ($row['score'] <= 69) {
        $grade = 'B';
        $remark = 'Very Good – Well Done';
    } else {
        $grade = 'A';
        $remark = 'Excellent – Keep It Up!';
    }

    echo "<tr>
            <td>{$row['subject_name']}</td>
            <td>{$row['score']}</td>
            <td>$grade</td>
            <td>{$row['subject_position']}</td>
            <td>$remark</td>
          </tr>";
}

echo "</table>";

// Bar chart container
echo "<div class='barChartContainer'>
      <h3>Performance Chart</h3>";

for($i=0; $i < count($subjects); $i++){
    $width = $scores[$i];
    echo "<div class='barLabel'>{$subjects[$i]}</div>";
    echo "<div class='bar' style='width: {$width}%;'>{$scores[$i]}</div>";
}

echo "</div>";
?>

<button class="printButton" onclick="window.print()">Print Result</button>

</body>
</html>
