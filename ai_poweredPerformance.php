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
             <div class='schoolBanner'> Overall Performance</div>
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

// SUBJECT SCORES -> AI FEEDBACK
$sql = "SELECT add_subject_table.subject_id,add_subject_table.subject_name,add_subject_table.class_name,
               score_table.subject_position,score_table.score,score_table.current_year ,score_table.current_term
        FROM add_subject_table 
        INNER JOIN score_table ON add_subject_table.subject_id= score_table.subject_id 
        WHERE score_table.s_id=$studentID 
        AND score_table.current_year='$s_current_session' 
        AND score_table.current_term='$s_current_term'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result)>0){
    $count = 0;
    while($row = mysqli_fetch_assoc($result)){
        $subject = $row['subject_name'];
        $score   = $row['score'];

        // Generate AI feedback based on score
        if($score < 40){
            $subjectFeedback = "In <strong>$subject</strong>, your score is quite low ($score). You need to put in more effort. You can check these helpful books: 
            <a href='https://www.gutenberg.org/'>Free Learning Resources</a> or 
            <a href='library.html'>School Library</a>.";
        }
        elseif($score < 70){
            $subjectFeedback = "In <strong>$subject</strong>, your score is average ($score). With more practice and reading, you can improve. Visit 
            <a href='https://openstax.org/'>OpenStax Free Textbooks</a> or 
            <a href='library.html'>School Library</a>.";
        }
        else {
            $subjectFeedback = "Excellent job in <strong>$subject</strong>! You scored $score. Keep up the good work and continue to excel!";
        }

        $count++;
        echo "
        <div class='reportCardContainer'>
             <div class='schoolBanner'> $subject Feedback</div>
             <span class='ai-feedback'>
                 <strong>AI Feedback:</strong> 
                 <span id='feedbackText$count'></span><span class='typing-cursor'></span>
             </span>
        </div>

        <script>
            const text$count = ".json_encode($subjectFeedback).";
            let i$count = 0;
            function typeWriter$count() {
                if (i$count < text$count.length) {
                    document.getElementById('feedbackText$count').innerHTML += text$count.charAt(i$count);
                    i$count++;
                    setTimeout(typeWriter$count, 40);
                }
            }
            window.addEventListener('load', typeWriter$count);
        </script>
        ";
    }
} else{
    echo'could not fetch student subject performance';
    exit();
}
?>
</body>
</html>
