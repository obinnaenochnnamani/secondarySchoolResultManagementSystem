<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}

$message = '';
// $currentTermT = $_SESSION['currentTerm'];
// $currentYearT = $_SESSION['currentYear'];
// echo $currentTermT;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';

    $subjectNameT = mysqli_real_escape_string($conn, $_POST['subjectName']);
    $classNameT = mysqli_real_escape_string($conn, $_POST['className']);

    // check Subject and class already exist
    $sql = "SELECT * FROM add_subject_table WHERE subject_name ='$subjectNameT' AND class_name='$classNameT'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo 'Subject already exist for that same class';
        exit();
    }

    $addToList = "INSERT INTO add_subject_table(subject_name,class_name)
                  VALUES ('$subjectNameT','$classNameT')";
    if (mysqli_query($conn, $addToList)) {
        echo "Subject added successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
        echo 'unable to add subject';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title> Add Subject - IMT Staff Secondary School</title>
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
.form-container {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    max-width: 500px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.form-container label {
    font-weight: 500;
    color: #333;
    margin-bottom: 5px;
}

.form-container input {
    padding: 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 100%;
    margin-bottom: 15px;
}

.submit-btn {
    padding: 12px;
    background-color: #0057ff;
    color: white;
    font-weight: 600;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    width: 100%;
}

.submit-btn:hover {
    background-color: #0042cc;
}

/* Table */
.table-container {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

thead {
    background-color: #0057ff;
    color: white;
}

tbody tr:hover {
    background-color: #f1f4ff;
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
        <a href="addClassMain.php"><i class="fa-solid fa-school"></i> Add Class</a>
        <a href="addSubject.php" class="active"><i class="fa-solid fa-book"></i> Add Subject</a>
        <a href="classPositionList.php"><i class="fa-solid fa-list"></i> Results</a>
        <a href="#" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="page-title">Add Subject <i class="fa-solid fa-book"></i></div>

        <div class="form-container">
            <form method="POST" action="addSubject.php">
                <label for="subjectName">Subject Name:</label>
                <input type="text" id="subjectName" name="subjectName" required>

                <label for="className">Class Name:</label>
                <input type="text" id="className" name="className" required>

                <input type="submit" value="Add Subject" class="submit-btn">
            </form>
        </div>

        <div class="table-container">
            <?php
            include 'connection.php';
            $sql = "SELECT * FROM add_subject_table";
            $result = mysqli_query($conn, $sql);
            ?>
            <table>
                <thead>
                    <tr>
                        <th>SUBJECT NAME</th>
                        <th>CLASS NAME</th>
                        
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['subject_name']) ?></td>
                        <td><?= htmlspecialchars($user['class_name']) ?></td>
                        
                        <td>
                            <a href="updateSubject.php?id=<?= $user['subject_id'] ?>">Edit</a> |
                            <a href="deleteSubject.php?id=<?= $user['subject_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
