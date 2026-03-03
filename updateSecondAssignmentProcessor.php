<?php
session_start();

if (!isset($_SESSION['teacherUsername'])) {
    header('Location:teachersLogin.php');
    exit();
}
include 'connection.php';

$TName=$_SESSION['teacherName'];
echo  $TName;
$currentTerm= $_SESSION['currentTerm'];
$currentYear= $_SESSION['currentYear'];
$teacherSubject= $_SESSION['teacherSubject'];
$teacherClass= $_SESSION['teacherClass'];
$subjectID= $_SESSION['subjectID'];

echo $currentTerm;
echo $currentYear;
echo $teacherSubject;
echo $teacherClass ;
echo $_SESSION['subjectID'];
echo $_SESSION['classID'];
$ClassId= $_SESSION['classID'];


$scoreMessege='';

$idStudent = $_GET['id'];

// check if student  already  exist in the positioning table
                     $sql = "SELECT * FROM positioning WHERE s_id =$idStudent AND current_year='$currentYear' AND current_term='$currentTerm'";
                     $result = mysqli_query($conn, $sql);
                    
                    
                    
                if($result->num_rows > 0 ){
                    // SUMMATION OF EACH STUDENT TOTAL SCORE
                    
                $sql = "SELECT SUM(score) AS score FROM score_table WHERE s_id =$idStudent  AND current_year='$currentYear' AND current_term='$currentTerm'";
                $result = mysqli_query($conn, $sql);
                

                if (mysqli_num_rows($result)>0) {
                        $row = mysqli_fetch_assoc($result);
                        $SumtotalScore= number_format($row['score']);
                        $sql = "UPDATE positioning SET over_all_total = $SumtotalScore WHERE s_id= $idStudent AND current_term='$currentTerm' AND current_year='$currentYear' ";
                    if (mysqli_query($conn, $sql)) {
                        // get the student average score
                        $sql = "SELECT AVG(score) AS score FROM score_table WHERE s_id =$idStudent  AND current_year='$currentYear' AND current_term='$currentTerm'";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result)>0) {
                            $row = mysqli_fetch_assoc($result);
                            $StudentAverageScore= number_format($row['score'],2);
                            $sql = "UPDATE positioning SET average_score = $StudentAverageScore WHERE s_id= $idStudent AND current_term='$currentTerm' AND current_year='$currentYear' ";
                            if (mysqli_query($conn, $sql)) {
                                header('Location:secondAssignment.php');
                                exit();

                            }
                        }

                       
                    }

                    }

                }
                
                // SUMMATION OF EACH STUDENT TOTAL SCORE
                $sql = "SELECT SUM(score) AS score FROM score_table WHERE s_id =$idStudent  AND current_year='$currentYear' AND current_term='$currentTerm'";
                $result = mysqli_query($conn, $sql);
                if($result->num_rows > 0 ){
                    $row = mysqli_fetch_assoc($result);
                    $SumtotalScore= number_format($row['score']);
                    $sql = "INSERT INTO positioning(s_id, class_id, over_all_total, current_term, current_year ) VALUES($idStudent, $ClassId, $SumtotalScore,'$currentTerm','$currentYear')";
                    if (mysqli_query($conn, $sql)) {
                        
                        // get the student average score
                        $sql = "SELECT AVG(score) AS score FROM score_table WHERE s_id =$idStudent  AND current_year='$currentYear' AND current_term='$currentTerm'";
                        $result = mysqli_query($conn, $sql);
                        if (mysqli_num_rows($result)>0) {
                            $row = mysqli_fetch_assoc($result);
                            $StudentAverageScore= number_format($row['score'],2);
                            $sql = "UPDATE positioning SET average_score = $StudentAverageScore WHERE s_id= $idStudent AND current_term='$currentTerm' AND current_year='$currentYear' ";
                            if (mysqli_query($conn, $sql)) {
                                header('Location:secondAssignment.php');
                                exit();

                            }
                        }

                       
        }

                    }


