<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
include 'connection.php';

$idTeacher = $_GET['id'];

$sql = "DELETE FROM teacherstable WHERE id = $idTeacher";
if (mysqli_query($conn, $sql)) {
    header('Location: addStaff.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>
