<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
$currentTerm= $_SESSION['currentTerm'];
$currentYear=$_SESSION['currentYear'];
?>          

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Class Positions</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: "Poppins", sans-serif;
    background-color: #f5f7ff;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Header */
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
    flex: 1;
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

/* Table */
.table-container {
    background-color: white;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    overflow-x: auto;
}

table {
    border-collapse: collapse;
    width: 100%;
}

th, td {
    text-align: center;
    padding: 12px;
}

th {
    background-color: #0057ff;
    color: white;
}

tr:nth-child(even) {
    background-color: #f0f0f0;
}

tr:hover {
    background-color: #555;
    color: white;
}

.actionItem {
    padding: 5px 10px;
    border-radius: 5px;
    background-color: #0057ff;
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

.actionItem:hover {
    background-color: #0042cc;
    color: #fff;
}
</style>
</head>
<body>

<header>
    <div class="logo-section">
        <img src="logo-placeholder.png" alt="School Logo">
        <h1><i class="fa-solid fa-school"></i> IMT Staff Secondary School</h1>
    </div>
</header>

<div class="admin-layout">
    <div class="sidebar">
        <h2><i class="fa-solid fa-user-shield"></i> Admin Panel</h2>
        <a href="adminDashboard.php"><i class="fa-solid fa-gauge"></i> Dashboard</a>
        <a href="addStudent.php"><i class="fa-solid fa-user-plus"></i> Add Student</a>
        <a href="addStaff.php"><i class="fa-solid fa-chalkboard-user"></i> Add Teacher</a>
        <a href="addClassMain.php"><i class="fa-solid fa-school"></i> Add Class</a>
        <a href="addSubject.php"><i class="fa-solid fa-book"></i> Add Subject</a>
        <a href="classPositionList.php" class="active"><i class="fa-solid fa-list"></i> Results</a>
        <a href="adminLogout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="page-title"><i class="fa-solid fa-list"></i> Class Positions</div>

        <div class="table-container">
            <?php
            include 'connection.php';
            $sql = "SELECT * FROM add_class_table";
            $result = mysqli_query($conn, $sql);
            ?>

            <table>
                <tr>
                    <th>CLASS NAME</th>
                    
                    <th>CHECK RESULT</th>
                </tr>
                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($user['class_name']) ?></td>
                    
                    <td>
                        <a href="checkClassResult.php?id=<?= $user['class_id'] ?>" class="actionItem">View Result</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</div>

</body>
</html>
