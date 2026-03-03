<?php 
session_start();

if (!isset($_SESSION['studentId'])) {
    header('Location:studentLogin.php');
    exit();
}


$s_studentID= $_SESSION['studentId'];
      $s_firstName= $_SESSION['firstName'];
      $s_surname= $_SESSION['surname'];
      $s_otherName=$_SESSION['otherName'];
      $s_class= $_SESSION['studentClass'] ;
      $s_current_session=$_SESSION['currentSession'];
      $s_current_term= $_SESSION['currentTerm'] ;





?>












<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Profile</title>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Poppins', sans-serif;
    }

    body {
        background: #f4f6f9;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    .profile-container {
        background: #fff;
        width: 90%;
        max-width: 450px;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        text-align: center;
    }

    .profile-pic {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        overflow: hidden;
        margin: 0 auto 15px;
        border: 4px solid #4a90e2;
    }

    .profile-pic img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    h2 {
        color: #333;
        margin-bottom: 5px;
    }

    p.role {
        color: #777;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .info {
        text-align: left;
        margin-top: 10px;
    }

    .info h3 {
        font-size: 18px;
        margin-bottom: 8px;
        color: #4a90e2;
    }

    .info p {
        font-size: 14px;
        margin: 4px 0;
        color: #333;
    }

    .btn-container {
        margin-top: 20px;
        display: flex;
        justify-content: space-around;
    }

    .btn {
        background: #4a90e2;
        color: #fff;
        padding: 10px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background: #357ABD;
    }

    /* Responsive */
    @media (max-width: 480px) {
        .profile-container {
            padding: 15px;
        }
        .btn {
            font-size: 13px;
            padding: 8px 14px;
        }
    }
</style>
</head>
<body>
    <div class="profile-container">
        <div class="profile-pic">
            <img src="images/img1.png" alt="Student Photo">
        </div>
        <h2><?php echo $s_firstName;     ?></h2>
        <p class="role"> Secondary School</p>

        <div class="info">
            <h3>Student Information</h3>
            <p><strong>ID:</strong> <?php   echo $s_studentID?></p>
            <p><strong>Current Term:</strong> <?php  echo $s_current_term ;?></p>
            <p><strong>Academic Year:</strong> <?php echo $s_current_session;  ?></p>
            <p><strong>Current Class:</strong> <?php echo $s_class; ?> </p>
        </div>

        <div class="btn-container">
            <!-- <a href="#" class="btn">Check Result</a>
            <a href="#" class="btn">Edit Profile</a> -->
        </div>
    </div>
</body>
</html>
