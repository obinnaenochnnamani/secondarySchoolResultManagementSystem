<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}

// $currentTerm= $_SESSION['currentTerm'];
// $currentYear=$_SESSION['currentYear'];
$message='';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';
    $tableNameT= mysqli_real_escape_string($conn, $_POST['className']);
    
    $sql = "SELECT * FROM add_class_table WHERE class_name ='$tableNameT' ";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result)>0) {
        echo 'class already exist';
        exit();
    }

    $addToList="INSERT INTO  add_class_table(class_name)VALUES ('$tableNameT')";
    if (mysqli_query($conn, $addToList)) {
        echo "Class added successfully.";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Class - IMT Staff Secondary School</title>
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

.message {
    text-align: center;
    font-weight: 500;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.message.success {
    background-color: #e3f8e6;
    color: #0c7a00;
}

.message.error {
    background-color: #ffe5e5;
    color: #c00000;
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

/* Table */
.table-section {
    margin-top: 40px;
    background: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
}

thead {
    background-color: #0057ff;
    color: white;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

tbody tr:hover {
    background-color: #f1f4ff;
}

a.action-link {
    color: #0057ff;
    text-decoration: none;
}

a.action-link:hover {
    text-decoration: underline;
}

/* Mobile adjustments */
@media (max-width: 768px) {
    .sidebar {
        display: none;
    }

    .main-content {
        padding: 10px;
    }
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
        <div class="page-title">Add Class <i class="fa-solid fa-school"></i></div>

        <?php if (!empty($message)): ?>
            <div class="message <?= strpos($message, 'successfully') !== false ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="addClassMain.php">
            <label for="className">Class Name:</label>
            <input type="text" id="className" name="className" required placeholder="e.g JSS1A">
            <input type="submit" value="Add Class" class="submit-btn">
        </form>

        <div class="table-section">
            <h3>Class List</h3>
            <?php
            include 'connection.php';
            $sql = "SELECT * FROM add_class_table";
            $result = mysqli_query($conn, $sql);
            ?>
            <table>
                <thead>
                    <tr>
                        <th>CLASS NAME</th>
                        
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['class_name']) ?></td>
                        
                        <td>
                            <a href="updateClassMain.php?id=<?= $user['class_id'] ?>" class="action-link">Edit</a> |
                            <a href="deleteClassMain.php?id=<?= $user['class_id'] ?>" class="action-link" onclick="return confirm('Are you sure?')">Delete</a>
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
