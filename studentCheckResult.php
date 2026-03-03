<?php
session_start();

if (!isset($_SESSION['studentId'])) {
    header('Location: studentLogin.php');
    exit();
}

$s_studentID = $_SESSION['studentId'];
$s_firstName = $_SESSION['firstName'];
$s_surname = $_SESSION['surname'];
$s_otherName = $_SESSION['otherName'];
$s_class = $_SESSION['studentClass'];
$s_current_session = $_SESSION['currentSession'];
$s_current_term = $_SESSION['currentTerm'];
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
      background: #f4f6f9;
      margin: 0;
      padding: 20px;
    }

    .school-banner {
      background: #0057ff;
      color: white;
      text-align: center;
      padding: 20px;
      font-size: 26px;
      font-weight: bold;
      border-radius: 8px;
    }

    .reportCardContainer {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      margin: 20px auto;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
      max-width: 850px;
    }

    .topStyle {
      background: #0057ff;
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 22px;
      border-radius: 8px;
      margin-bottom: 15px;
    }

    .studentInfo {
      background-color: #f9f9f9;
      padding: 15px;
      font-size: 16px;
      border-radius: 8px;
      margin-bottom: 20px;

      line-height: 1.6;
    }

    table {
      border-collapse: collapse;
      width: 100%;
      background: #fff;
      margin-top: 20px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0px 2px 8px rgba(0,0,0,0.05);
    }

    table th, table td {
      padding: 12px;
      text-align: center;
    }

    table th {
      background: #0057ff;
      color: white;
    }

    table tr:nth-child(even) {
      background: #f9f9f9;
    }

    /* AI Feedback Section */
    .ai-feedback {
      display: block;
      margin-top: 15px;
      padding: 12px;
      background: #e9f0ff;
      border-left: 5px solid #0057ff;
      font-size: 16px;
      color: #333;
      border-radius: 6px;
      min-height: 50px;
    }

    .chart-container {
      margin-top: 30px;
      text-align: center;
    }

    canvas {
      max-width: 100%;
    }

    .print-btn {
      display: block;
      margin: 30px auto;
      padding: 10px 20px;
      background: #0057ff;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-size: 16px;
    }

    .print-btn:hover {
      background: #003ecb;
    }
    .imit_logo{
      width: 7%;
      height: 7%;
      align-self: center;
    }

    @media print {
      .print-btn {
        display: none;
      }
      body {
        background: white;
      }
    }
  </style>
</head>
<body>

<div class="school-banner">
<img src="imitss_image/IMIT_logo.png" class="imit_logo">  <BR>
 IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY - STAFF SECONDARY SCHOOL</div>

<div id="printArea">
  <div class="reportCardContainer">
    <div class="topStyle">STUDENT REPORT CARD</div>

<?php
$s_current_session = $_SESSION['currentSession'];
$s_current_term = $_SESSION['currentTerm'];
$studentID = $_GET['id'];

include 'connection.php';
$sql = "SELECT * FROM student_table WHERE s_id = $studentID";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    echo "
      <div class='studentInfo'>
        <p><strong>Name:</strong> {$row['s_sname']} {$row['s_fname']} {$row['s_oname']}</p>
        <p><strong>Gender:</strong> {$row['s_gender']} | <strong>Class:</strong> {$row['s_class']}</p>
        <p><strong>Student ID:</strong> {$row['s_id']}</p>
        <p><strong>Term:</strong> $s_current_term | <strong>Session:</strong> $s_current_session</p>
      </div>
    ";
  }
} else {
  echo 'Could not fetch student information.';
  exit();
}

$sql = "SELECT * FROM positioning WHERE s_id =$studentID AND current_term='$s_current_term' AND current_year='$s_current_session'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    if ($row['average_score'] < 50) {
      $feeback = 'Your average score is below 50. You need to work very hard next term. Try revising your subjects regularly.';
    } elseif ($row['average_score'] < 70) {
      $feeback = 'Your average score is good but can improve. Keep studying consistently.';
    } else {
      $feeback = 'Excellent performance! Keep it up!';
    }

    echo "
      <div class='schoolBanner'><strong>Performance Summary</strong></div>
      <p><strong>Class Position:</strong> {$row['class_position']}</p>
      <p><strong>Class Average:</strong> {$row['average_score']}%</p>
      <div class='ai-feedback'><strong>General Remark:</strong> $feeback</div>
    ";
  }
} else {
  echo 'Could not fetch class position.';
  exit();
}
?>

<table id="resultTable">
  <tr>
    <th>Subject</th>
    <th>Total Score</th>
    <th>Grade</th>
    <th>Subject Position</th>
    <th>Remark</th>
  </tr>

<?php
$remark = '';
$subjects = [];
$scores = [];

$sql = "SELECT add_subject_table.subject_name,score_table.subject_position,score_table.score
FROM add_subject_table 
INNER JOIN score_table ON add_subject_table.subject_id = score_table.subject_id 
WHERE score_table.s_id = $studentID 
AND score_table.current_year = '$s_current_session' 
AND score_table.current_term = '$s_current_term'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
    $score = $row['score'];
    if ($score < 30) {
      $grade = 'F'; $remark = 'Fail - Needs serious improvement';
    } elseif ($score <= 39) {
      $grade = 'E'; $remark = 'Poor - Put in more effort';
    } elseif ($score <= 49) {
      $grade = 'D'; $remark = 'Pass - Fair performance';
    } elseif ($score <= 59) {
      $grade = 'C'; $remark = 'Good - Keep working';
    } elseif ($score <= 69) {
      $grade = 'B'; $remark = 'Very Good - Well done';
    } else {
      $grade = 'A'; $remark = 'Excellent - Outstanding performance';
    }

    echo "
    <tr>
      <td>{$row['subject_name']}</td>
      <td>{$score}</td>
      <td>{$grade}</td>
      <td>{$row['subject_position']}</td>
      <td>{$remark}</td>
    </tr>
    ";

    // collect for chart
    $subjects[] = $row['subject_name'];
    $scores[] = $score;
  }
} else {
  echo 'Could not fetch result records.';
  exit();
}

mysqli_close($conn);
?>
</table>

<div class="chart-container">
  <h3>Performance Analysis</h3>
  <canvas id="scoreChart"></canvas>
</div>
</div> <!-- end print area -->

<button class="print-btn" onclick="window.print()">🖨 Print Result</button>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const subjects = <?php echo json_encode($subjects); ?>;
  const scores = <?php echo json_encode($scores); ?>;

  const ctx = document.getElementById('scoreChart').getContext('2d');
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: subjects,
      datasets: [{
        label: 'Scores',
        data: scores,
        backgroundColor: '#0057ff',
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        title: {
          display: true,
          text: 'Subject Scores Bar Chart',
          color: '#333',
          font: { size: 16 }
        }
      },
      scales: {
        y: {
          beginAtZero: true,
          max: 100,
          title: { display: true, text: 'Score (%)' }
        }
      }
    }
  });
</script>
</body>
</html>
