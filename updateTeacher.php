<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
include 'connection.php';

$idTeacher = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $techernameT = mysqli_real_escape_string($conn, $_POST['teacherName']);
    $usernameT = mysqli_real_escape_string($conn, $_POST['username']);
    $subjectT = mysqli_real_escape_string($conn, $_POST['subject']);
    $techerclassT = mysqli_real_escape_string($conn, $_POST['teacherClass']);

    $sql = "UPDATE teacherstable 
            SET staffname = '$techernameT', 
                staffusername = '$usernameT', 
                staffsubject='$subjectT', 
                staffclass='$techerclassT'  
            WHERE id = $idTeacher";
    if (mysqli_query($conn, $sql)) {
        header('Location: addStaff.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM teacherstable WHERE id = $idTeacher";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Teacher - IMT Staff Secondary School</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background-color: #f5f7ff;
        display: flex;
        flex-direction: column;
        height: 100vh;
    }

    /* Top Banner */
    header {
        background-color: #0057ff;
        color: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 20px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    header .logo-section {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    header img {
        height: 40px;
        width: 40px;
        border-radius: 50%;
        background-color: white;
    }

    header h1 {
        font-size: 1rem;
        margin: 0;
        font-weight: 600;
    }

    /* Layout */
    .admin-layout {
        display: flex;
        height: 100%;
    }

    /* Sidebar */
    .sidebar {
        background-color: #0042cc;
        color: white;
        width: 250px;
        padding: 20px;
        display: flex;
        flex-direction: column;
    }

    .sidebar h2 {
        text-align: center;
        font-size: 1.1rem;
        margin-bottom: 25px;
    }

    .sidebar a {
        text-decoration: none;
        color: white;
        padding: 10px;
        margin-bottom: 10px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
    }

    .sidebar a:hover {
        background-color: white;
        color: #0057ff;
    }

    .sidebar .logout {
        margin-top: auto;
        background-color: #ff4d4d;
        text-align: center;
    }

    /* Main Content */
    .main-content {
        flex: 1;
        padding: 30px;
        overflow-y: auto;
    }

    .page-title {
        font-size: 1.3rem;
        color: #0057ff;
        font-weight: 600;
        margin-bottom: 20px;
    }

    form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        background-color: white;
        padding: 25px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        max-width: 700px;
    }

    label {
        font-weight: 500;
        color: #333;
    }

    input {
        padding: 12px;
        border-radius: 6px;
        border: 1px solid #ccc;
        margin-top: 6px;
        width: 100%;
        font-size: 0.9rem;
    }

    input:focus {
        outline: none;
        border-color: #0057ff;
        box-shadow: 0 0 5px rgba(0,87,255,0.3);
    }

    .submit-btn {
        grid-column: span 2;
        padding: 12px;
        background-color: #0057ff;
        color: white;
        font-weight: 600;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .submit-btn:hover {
        background-color: #0042cc;
    }

    .back-btn {
        display: inline-block;
        margin-top: 20px;
        background-color: #ccc;
        color: #333;
        padding: 10px 15px;
        border-radius: 6px;
        text-decoration: none;
        transition: background 0.3s;
    }

    .back-btn:hover {
        background-color: #bbb;
    }

    @media (max-width: 768px) {
        .sidebar { display: none; }
        .main-content { padding: 15px; }
        header h1 { font-size: 0.9rem; }
    }
</style>
</head>
<body>

<header>
    <div class="logo-section">
        <img src="logo-placeholder.png" alt="School Logo">
        <h1><i class="fa-solid fa-school"></i> Ihechukwu Madubuike Institute of Technology Staff Secondary School</h1>
    </div>
</header>

<div class="admin-layout">
    <div class="sidebar">
        <h2><i class="fa-solid fa-user-shield"></i> Admin Panel</h2>
        <a href="adminDashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="addStaff.php" class="active"><i class="fa-solid fa-chalkboard-user"></i> Teachers</a>
        <a href="addStudent.php"><i class="fa-solid fa-user-graduate"></i> Students</a>
        <a href="addSubject.php"><i class="fa-solid fa-book"></i> Subjects</a>
        <a href="classPositionList.php"><i class="fa-solid fa-list"></i> Results</a>
        <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="page-title"><i class="fa-solid fa-pen-to-square"></i> Edit Teacher Info</div>

        <form method="POST" action="updateTeacher.php?id=<?= $idTeacher ?>">
            <div>
                <label for="teacherName">Name:</label>
                <input type="text" id="teacherName" name="teacherName" value="<?= htmlspecialchars($user['staffname']) ?>" required>
            </div>

            <div>
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" value="<?= htmlspecialchars($user['staffusername']) ?>" required>
            </div>

            <div>
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" value="<?= htmlspecialchars($user['staffsubject']) ?>" required>
            </div>

            <div>
                <label for="teacherClass">Class:</label>
                <input type="text" id="teacherClass" name="teacherClass" value="<?= htmlspecialchars($user['staffclass']) ?>" required>
            </div>

            <button type="submit" class="submit-btn"><i class="fa-solid fa-floppy-disk"></i> Update</button>
        </form>

        <a href="addStaff.php" class="back-btn"><i class="fa-solid fa-arrow-left"></i> Back</a>
    </div>
</div>

</body>
</html>
