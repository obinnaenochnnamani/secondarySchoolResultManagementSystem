<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
include 'connection.php';

$idMainClass = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mainClassNameT = mysqli_real_escape_string($conn, $_POST['className']);
    
    $sql = "UPDATE add_class_table SET class_name = '$mainClassNameT'  WHERE class_id = $idMainClass";
    if (mysqli_query($conn, $sql)) {
        header('Location: addClassMain.php');
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}

$sql = "SELECT * FROM add_class_table WHERE class_id = $idMainClass";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Class - IMT Staff Secondary School</title>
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
    transition: 0.3s ease;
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

.sidebar a:hover, .sidebar a.active {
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
    padding: 20px;
    overflow-y: auto;
}

.page-title {
    font-size: 1.3rem;
    color: #0057ff;
    font-weight: 600;
    margin-bottom: 20px;
}

/* Form */
form {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    max-width: 400px;
}

label {
    font-weight: 500;
    color: #333;
    margin-bottom: 5px;
}

input {
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 100%;
}

input:focus {
    outline: none;
    border-color: #0057ff;
    box-shadow: 0 0 5px rgba(0,87,255,0.3);
}

.submit-btn {
    padding: 12px;
    background-color: #0057ff;
    color: white;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s ease;
}

.submit-btn:hover {
    background-color: #0042cc;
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
        <a href="addStudent.php"><i class="fa-solid fa-user-plus"></i> Add Student</a>
        <a href="addStaff.php"><i class="fa-solid fa-chalkboard-user"></i> Add Teacher</a>
        <a href="addClassMain.php" class="active"><i class="fa-solid fa-school"></i> Add Class</a>
        <a href="addSubject.php"><i class="fa-solid fa-book"></i> Add Subject</a>
        <a href="classPositionList.php"><i class="fa-solid fa-list"></i> Results</a>
        <a href="#" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="page-title">Edit Class <i class="fa-solid fa-school"></i></div>

        <form method="POST" action="updateClassMain.php?id=<?= $idMainClass ?>">
            <label for="className">Class Name:</label>
            <input type="text" id="className" name="className" value="<?= htmlspecialchars($user['class_name']) ?>" required>
            <input type="submit" value="Update Class" class="submit-btn">
        </form>
    </div>
</div>

</body>
</html>
