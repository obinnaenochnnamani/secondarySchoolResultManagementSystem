<?php
session_start();


if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
$currentTerm= $_SESSION['currentTerm'];
$currentYear=$_SESSION['currentYear'];

            
$message='';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    include 'connection.php';
    

   
    $tableNameT= mysqli_real_escape_string($conn, $_POST['className']);
    
    // check class  already exit
    $sql = "SELECT * FROM add_class_table WHERE class_name ='$tableNameT' AND current_term='$currentTerm' AND current_year='$currentYear'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result)>0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['ClassID'] = $row['class_id'];
        $_SESSION['ClassName'] = $row['class_name'];
        $_SESSION['classExistMessage'] = 'class alredy exist';
        // header('Location:addStudent.php');
        echo 'class already exist';
        
        exit();
            
        }
   
   // CREATING NEW CLASS
//    $sql ="CREATE TABLE $tableNameT(s_id int primary key auto_increment, 
//    s_fname varchar(100) not null,
//   s_sname varchar(100) not null,
//   s_oname varchar(100) not null,
//    s_gender varchar(15) not null,
//    s_class varchar(20) not null,
//    s_admission_session varchar(20) not null,
//    s_exam_session varchar(20) not null,
//    s_term varchar(20) not null
   
//   ); ";
    
        $addToList="INSERT INTO  add_class_table(class_name, current_term, current_year )VALUES ('$tableNameT', '$currentTerm', '$currentYear')";
        if (mysqli_query($conn, $addToList)) {
            echo "Class added successfully.";
        }
   else {
        echo "Error: " . mysqli_error($conn);
        echo 'unable to class';
    }


    ////////////////////////////////////////////
} else{
    $message='could not add class';
}  


/// the codes below displays the teachers list


?>