<?php
session_start();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';

    $student_id = mysqli_real_escape_string($conn, $_POST['studentID']);
    $student_pwd = mysqli_real_escape_string($conn, $_POST['studentPassword']);
    

    $sql = "SELECT * FROM student_table WHERE s_id ='$student_id' AND s_password='$student_pwd'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        // Successful login
        $_SESSION['studentId'] = $row['s_id'];
        $_SESSION['firstName'] = $row['s_fname'];
        $_SESSION['surname'] = $row['s_sname'];
        $_SESSION['otherName'] = $row['s_oname'];
        $_SESSION['studentClass'] = $row['s_class'];
        $_SESSION['currentSession'] = $row['s_exam_session'];
        $_SESSION['currentTerm'] = $row['s_term'];
        header('Location:studentDashboard.php');
        exit();

       
    } else {
        echo 'Invalid username or password.';
    }
}
?>







<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login</title>
<link rel="stylesheet" href="studentLogin.css">
<!-- Font Awesome -->
<link rel='stylesheet' href='fontawesome/css/all.min.css'>
<body>

<div class="login-container">
    <div class="login-box">
        <h2><i class="fas fa-user-graduate"></i> Student Login</h2>
        <form action="studentLogin.php" method="POST">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="studentID" placeholder="studentID" required>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="studentPassword" placeholder="Password" required>
            </div>
            <button type="submit" class="login-btn">Login</button>
            <p class="extra-link">Forgot Password? <a href="#">Click Here</a></p>
        </form>
    </div>
</div>

</body>
</html>
