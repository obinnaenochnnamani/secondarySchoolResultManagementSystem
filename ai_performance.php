<?php
 session_start();

 if (!isset($_SESSION['studentId'])) {
     header('Location: studentLogin.php');
     exit();
 }

 $s_studentID= $_SESSION['studentId'];
 $s_firstName= $_SESSION['firstName'];
 $s_surname= $_SESSION['surname'];
 $s_otherName=$_SESSION['otherName'];
 $s_class= $_SESSION['studentClass'];
 $s_current_session=$_SESSION['currentSession'];
 $s_current_term= $_SESSION['currentTerm'];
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

    .reportCardContainer {
      background: #fff;
      border-radius: 12px;
      padding: 20px;
      margin: 20px auto;
      box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
      max-width: 850px;
    }

    .topStyle {
      background: linear-gradient(135deg, #4CAF50, #2e7d32);
      color: white;
      text-align: center;
      padding: 15px;
      font-size: 24px;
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

    .schoolBanner {
      font-weight: bold;
      font-size: 20px;
      margin-bottom: 10px;
      color: #4CAF50;
    }

    /* AI Feedback Section */
    .ai-feedback {
      display: block;
      margin-top: 15px;
      padding: 12px;
      background: #f1f8e9;
      border-left: 5px solid #4CAF50;
      font-size: 16px;
      color: #333;
      border-radius: 6px;
      min-height: 50px;
    }

    .typing-cursor {
      display: inline-block;
      width: 2px;
      background: #4CAF50;
      margin-left: 2px;
      animation: blink 0.7s infinite;
    }

    @keyframes blink {
      0%, 100% { background: transparent; }
      50% { background: #4CAF50; }
    }

    /* Bar chart styles */
    #barChart {
      display: flex;
      align-items: flex-end;
      gap: 15px;
      height: 300px;
      padding: 20px;
      border: 1px solid #ddd;
      border-radius: 10px;
      background: #fafafa;
      overflow-x: auto;
    }
    .bar {
      flex: 0 0 60px;
      background: linear-gradient(135deg, #4CAF50, #2e7d32);
      border-radius: 8px 8px 0 0;
      text-align: center;
      color: #fff;
      font-weight: bold;
      position: relative;
      transition: 0.3s;
    }
    .bar:hover {
      background: linear-gradient(135deg, #66bb6a, #388e3c);
      transform: scale(1.05);
    }
    .bar-label {
      position: absolute;
      bottom: -20px;
      width: 100%;
      font-size: 12px;
      color: #333;
    }
    .bar-score {
      position: absolute;
      top: -20px;
      width: 100%;
      font-size: 13px;
      color: #333;
    }
  </style>
</head>
<body>
<?php
$s_current_session=$_SESSION['currentSession'];
$s_current_term= $_SESSION['currentTerm'];
$studentID=$_GET['id'];

include 'connection.php';
$sql = "SELECT * FROM student_table WHERE s_id = $studentID";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){
    while($row = mysqli_fetch_assoc($result)){
        echo"
        <div class='reportCardContainer'>
             <div class='topStyle'> RESULT</div>
             <div class='studentInfo'>
             <p><strong>Name:</strong> {$row['s_sname']} {$row['s_fname']} {$row['s_oname']}</p>
             <p><strong>Gender:</strong> {$row['s_gender']} | <strong>Class:</strong> {$row['s_class']}</p>
             <p><strong>StudentID:</strong> {$row['s_id']}</p>
             <p><strong>Term:</strong> $s_current_term | <strong>Session:</strong> $s_current_session</p>
             </div>
        </div>
        ";
    }
} else{
    echo'could not fetch student information at the moment';
    exit();
}

// GET STUDENT CLASS POSITION
$sql = "SELECT * FROM positioning WHERE s_id =$studentID AND current_term='$s_current_term' AND current_year='$s_current_session'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){
  $feeback="";
    while($row = mysqli_fetch_assoc($result)){
        if($row['average_score'] < 50){
            $feeback='Your average score is below 50. You need to work very hard next term. I suggest you click <a href="library.html">library</a> to read more books.';
        }
        elseif($row['average_score'] < 70){
            $feeback='Your average score is below 70. You need to work harder next term.';
        }
        else {
            $feeback='You have a nice result. Keep it up!';
        }
       
        echo"
        <div class='reportCardContainer'>
             <div class='schoolBanner'> Performance</div>
             <p><strong>Class Position:</strong> {$row['class_position']}</p>
             <p><strong>Class Average:</strong> {$row['average_score']}</p>
             <span class='ai-feedback'>
                 <strong>AI Feedback:</strong> 
                 <span id='feedbackText'></span><span class='typing-cursor'></span>
             </span>
        </div>
        ";

        // typing effect script
        echo "
        <script>
            const text = ".json_encode($feeback).";
            let i = 0;
            function typeWriter() {
                if (i < text.length) {
                    document.getElementById('feedbackText').innerHTML += text.charAt(i);
                    i++;
                    setTimeout(typeWriter, 40);
                }
            }
            window.onload = typeWriter;
        </script>
        ";
    }
} else{
    echo'could not fetch class position';
    exit();
}

// SUBJECT SCORES -> BAR CHART
$sql = "SELECT add_subject_table.subject_id,add_subject_table.subject_name,add_subject_table.class_name,
               score_table.subject_position,score_table.score,score_table.current_year ,score_table.current_term
        FROM add_subject_table 
        INNER JOIN score_table ON add_subject_table.subject_id= score_table.subject_id 
        WHERE score_table.s_id=$studentID 
        AND score_table.current_year='$s_current_session' 
        AND score_table.current_term='$s_current_term'";
$result = mysqli_query($conn, $sql);

$subjects = [];
$scores   = [];
$grades   = [];
$positions= [];

if(mysqli_num_rows($result)>0){
    while($row = mysqli_fetch_assoc($result)){
        if($row['score']<30) $grade='F';
        elseif($row['score']<=39) $grade='E';
        elseif($row['score']<=49) $grade='D';
        elseif($row['score']<=59) $grade='C';
        elseif($row['score']<=69) $grade='B';
        else $grade='A';
        
        $subjects[]  = $row['subject_name'];
        $scores[]    = $row['score'];
        $grades[]    = $grade;
        $positions[] = $row['subject_position'];
    }
}
?>

<div class="reportCardContainer">
  <div class="schoolBanner">Subject Performance Chart</div>
  <div id="barChart"></div>
</div>

<script>
  const subjects  = <?php echo json_encode($subjects); ?>;
  const scores    = <?php echo json_encode($scores); ?>;
  const grades    = <?php echo json_encode($grades); ?>;
  const positions = <?php echo json_encode($positions); ?>;

  const chart = document.getElementById("barChart");

  const maxScore = 100; // normalize to 100
  subjects.forEach((subject, i) => {
    const bar = document.createElement("div");
    bar.className = "bar";
    bar.style.height = (scores[i] / maxScore * 100) + "%";
    
    // Score text
    const scoreLabel = document.createElement("div");
    scoreLabel.className = "bar-score";
    scoreLabel.textContent = scores[i] + " (" + grades[i] + ")";
    bar.appendChild(scoreLabel);

    // Subject name
    const label = document.createElement("div");
    label.className = "bar-label";
    label.textContent = subject;
    bar.appendChild(label);

    chart.appendChild(bar);
  });
</script>
</body>
</html>
