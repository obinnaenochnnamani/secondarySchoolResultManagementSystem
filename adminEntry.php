<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';
    
    
    $passwordAdmin = mysqli_real_escape_string($conn, $_POST['adminpassword']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $currentTerm = mysqli_real_escape_string($conn, $_POST['currentTerm']);
    $currentYear = mysqli_real_escape_string($conn, $_POST['currentYear']);
    
    $adminPassword = password_hash($passwordAdmin, PASSWORD_BCRYPT); // Hash the password
    $sql ="INSERT INTO staff(username,password,current_term, current_year) VALUES ('$username ', '$adminPassword', '$currentTerm', '$currentYear')";
    if (mysqli_query($conn, $sql)) {
        echo "Teacher added successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
        echo 'unable to addstaff';
    }


}



?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<form method="POST" action="adminEntry.php">
<label for="teacherName">Username:</label><br>
<input type="text" id="teacherName" name="username" required><br><br>

<label for="username">Password:</label><br>
<input type="password" id="username" name="adminpassword" required><br><br>

<label for="Subject">Current Term:</label><br>
<input type="text" id="subject" name="currentTerm" required><br><br>

<label for="teacherClass">Current Year</label><br>
<input type="text" id="teacherClass" name="currentYear" required><br><br>


<input type="checkbox" name="showPassword" id="showPassword" onclick="showpassword()">Show Password <br><br>
<input type="submit" value='Add Teacher'>
</form>
</body>
</html>