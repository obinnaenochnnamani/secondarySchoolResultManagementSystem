<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
include 'connection.php';

$idClassMain = $_GET['id'];

$sql = "DELETE FROM add_class_table WHERE class_id = $idClassMain";
if (mysqli_query($conn, $sql)) {
    header('Location: addClassMain.php');
    exit();
} else {
    echo "Error: " . $sql . "<br>" . mysqli_error($conn);
}
?>
