<?php
session_start();
session_unset();
session_destroy();
header('Location: teachersLogin.php');
exit();
?>