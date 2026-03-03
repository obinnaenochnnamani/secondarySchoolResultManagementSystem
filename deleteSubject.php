<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
include 'connection.php';

$idSubject = $_GET['id'];

$sql = "DELETE FROM score_table WHERE subject_id = $idSubject";
if (mysqli_query($conn, $sql)) {
    
    
} 

$sql = "DELETE FROM add_subject_table WHERE subject_id = $idSubject";
if (mysqli_query($conn, $sql)) {
    header('Location: addSubject.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>
