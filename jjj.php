<?php
session_start();

if (!isset($_SESSION['studentId'])) {
    header('Location:studentLogin.php');
    exit();
}


// echo $_SESSION['firstName'];
// echo $_SESSION['surname'];
// echo $_SESSION['currentSession'];

      $s_firstName= $_SESSION['firstName'];
      $s_surname= $_SESSION['surname'];
      $s_otherName=$_SESSION['otherName'];
      $s_class= $_SESSION['studentClass'] ;
      $s_current_session=$_SESSION['currentSession'];
      $s_current_tern= $_SESSION['currentTerm'] ;
?>