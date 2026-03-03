<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
include 'connection.php';

$idStudent = $_GET['id'];

$sql = "DELETE FROM student_table WHERE s_id = $idStudent";
if (mysqli_query($conn, $sql)) {
    
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}

$sql = "DELETE FROM score_table WHERE s_id = $idStudent";
if (mysqli_query($conn, $sql)) {
    header('Location: addStudent.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>
