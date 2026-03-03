<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
include 'connection.php';

$idStudent = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentFistName= mysqli_real_escape_string($conn, $_POST['firstName']);
    $studentSurname= mysqli_real_escape_string($conn, $_POST['surname']);
    $studentOtherName= mysqli_real_escape_string($conn, $_POST['otherName']);
    $studentGender= mysqli_real_escape_string($conn, $_POST['gender']);
    $studentClassName= mysqli_real_escape_string($conn, $_POST['studentClass']);
    $studentAdmissionYear= mysqli_real_escape_string($conn, $_POST['admissionSession']);
    $examinationYear= mysqli_real_escape_string($conn, $_POST['examsSession']);   
    $currentTerm= mysqli_real_escape_string($conn, $_POST['term']);  

    $sql = "UPDATE student_table 
            SET s_fname='$studentFistName', 
                s_sname='$studentSurname', 
                s_oname='$studentOtherName', 
                s_gender='$studentGender', 
                s_class='$studentClassName', 
                s_admission_session='$studentAdmissionYear', 
                s_exam_session='$examinationYear', 
                s_term='$currentTerm' 
            WHERE s_id = $idStudent";

    if (mysqli_query($conn, $sql)) {
        header('Location: addStudent.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM student_table WHERE s_id = $idStudent";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Student - Admin Panel</title>
<link rel="stylesheet" href="fontawesome/css/all.min.css">
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f4f6fc;
        color: #333;
    }

    .header {
        background-color: #0057ff;
        color: white;
        text-align: center;
        padding: 20px 10px;
        font-size: 20px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .header img {
        width: 50px;
        height: 50px;
        border-radius: 50%;
    }

    .form-container {
        max-width: 700px;
        background: white;
        margin: 40px auto;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 87, 255, 0.15);
    }

    h2 {
        text-align: center;
        color: #0057ff;
        margin-bottom: 25px;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        font-weight: 600;
        color: #333;
        margin-top: 10px;
    }

    input[type="text"],
    input[type="password"],
    select {
        padding: 12px;
        border: 1px solid #ccc;
        border-radius: 8px;
        margin-top: 5px;
        transition: border-color 0.3s ease;
    }

    input[type="text"]:focus,
    select:focus {
        border-color: #0057ff;
        outline: none;
    }

    .gender-options {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 10px;
    }

    .gender-options input {
        margin-right: 5px;
    }

    button {
        margin-top: 25px;
        padding: 12px;
        background-color: #0057ff;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background-color: #0040cc;
    }

    .back-link {
        text-align: center;
        margin-top: 15px;
    }

    .back-link a {
        color: #0057ff;
        text-decoration: none;
        font-weight: bold;
    }

    .back-link a:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .form-container {
            width: 90%;
            padding: 20px;
        }

        h2 {
            font-size: 18px;
        }

        .header {
            flex-direction: column;
            text-align: center;
        }
    }
</style>
</head>
<body>

<div class="header">
    <img src="images/school_logo.png" alt="School Logo">
    Ihechukwu Madubuike Institute of Technology Staff Secondary School
</div>

<div class="form-container">
    <h2><i class="fas fa-user-edit"></i> Edit Student Information</h2>

    <form method="POST" action="updateStudent.php?id=<?= $idStudent ?>">
        <label for="firstName">First Name:</label>
        <input type="text" id="firstName" name="firstName" value="<?= htmlspecialchars($user['s_fname']) ?>" required>

        <label for="surname">Surname:</label>
        <input type="text" id="surname" name="surname" value="<?= htmlspecialchars($user['s_sname']) ?>" required>

        <label for="otherName">Other Name:</label>
        <input type="text" id="otherName" name="otherName" value="<?= htmlspecialchars($user['s_oname']) ?>" >

        <label for="gender">Gender:</label>
        <div class="gender-options">
            <label><input type="radio" name="gender" value="Male" <?= $user['s_gender'] == 'Male' ? 'checked' : '' ?>> Male</label>
            <label><input type="radio" name="gender" value="Female" <?= $user['s_gender'] == 'Female' ? 'checked' : '' ?>> Female</label>
        </div>

        <label for="studentClass">Class:</label>
        <input type="text" id="studentClass" name="studentClass" value="<?= htmlspecialchars($user['s_class']) ?>" required>

        <label for="admissionSession">Admission Session:</label>
        <input type="text" id="admissionSession" name="admissionSession" value="<?= htmlspecialchars($user['s_admission_session']) ?>" required>

        <label for="examsSession">Examination Session:</label>
        <input type="text" id="examsSession" name="examsSession" value="<?= htmlspecialchars($user['s_exam_session']) ?>" required>

        <label for="term">Current Term:</label>
        <select name="term" id="term">
            <option value="First" <?= $user['s_term'] == 'First' ? 'selected' : '' ?>>First Term</option>
            <option value="Second" <?= $user['s_term'] == 'Second' ? 'selected' : '' ?>>Second Term</option>
            <option value="Third" <?= $user['s_term'] == 'Third' ? 'selected' : '' ?>>Third Term</option>
        </select>

        <button type="submit"><i class="fas fa-save"></i> Update Student</button>

        <div class="back-link">
            <a href="addStudent.php"><i class="fas fa-arrow-left"></i> Back to Student List</a>
        </div>
    </form>
</div>

</body>
</html>
