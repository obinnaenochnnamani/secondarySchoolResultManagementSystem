<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
$message = '';
$currentTerm = $_SESSION['currentTerm'];
$currentYear = $_SESSION['currentYear'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';

    $passwordT = $_POST['password'];
    $confirmPasswordT = $_POST['confirmpassword'];

    if ($passwordT === $confirmPasswordT) {
        $teachernameT = mysqli_real_escape_string($conn, $_POST['teacherName']);
        $usernameT = mysqli_real_escape_string($conn, $_POST['username']);
        $subjectT = mysqli_real_escape_string($conn, $_POST['subject']);
        $teacherclassT = mysqli_real_escape_string($conn, $_POST['teacherClass']);
        $teacherPassword = password_hash($passwordT, PASSWORD_BCRYPT);

        // Check if username already exists
        $sql = "SELECT * FROM teacherstable WHERE staffusername = '$usernameT'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            echo 'Email already in use, please enter a different one.';
            exit();
        }

        // Insert new teacher
        $sql = "INSERT INTO teacherstable(staffusername, staffsubject, staffpassword, staffname, staffclass, current_term, current_year)
                VALUES ('$usernameT','$subjectT', '$teacherPassword', '$teachernameT', '$teacherclassT', '$currentTerm', '$currentYear')";
        if (mysqli_query($conn, $sql)) {
            echo "Teacher added successfully.";
        } else {
            echo "Error: " . mysqli_error($conn);
            echo 'Unable to add teacher.';
        }

    } else {
        $message = 'Passwords do not match';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Teacher - IMT Staff Secondary School</title>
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

    .message.error {
        background-color: #ffe5e5;
        color: #c00000;
    }

    form {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 20px;
        background-color: white;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    label {
        font-weight: 500;
        color: #333;
    }

    input, select {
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

    table {
        width: 100%;
        border-collapse: collapse;
        background-color: white;
        margin-top: 30px;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    th {
        background-color: #0057ff;
        color: white;
        text-align: left;
        padding: 12px;
    }

    td {
        padding: 10px;
        border-bottom: 1px solid #ddd;
    }

    tr:hover {
        background-color: #f1f4ff;
    }

    a.action-link {
        color: #0057ff;
        text-decoration: none;
        font-weight: 500;
    }

    a.action-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 768px) {
        .sidebar { display: none; }
        .main-content { padding: 10px; }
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
        <a href="addStaff.php" class="active"><i class="fa-solid fa-chalkboard-user"></i> Add Teacher</a>
        <a href="addStudent.php"><i class="fa-solid fa-user-graduate"></i> Students</a>
        <a href="addSubject.php"><i class="fa-solid fa-book"></i> Subjects</a>
        <a href="classPositionList.php"><i class="fa-solid fa-list"></i> Results</a>
        <a href="logout.php" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="page-title"><i class="fa-solid fa-chalkboard-user"></i> Add Teacher</div>

        <?php if (!empty($message)): ?>
            <div class="message error"><?= htmlspecialchars($message) ?></div>
        <?php endif; ?>

        <form method="POST" action="addStaff.php">
            <div>
                <label for="teacherName">Name:</label>
                <input type="text" id="teacherName" name="teacherName" required>
            </div>

            <div>
                <label for="username">Email:</label>
                <input type="email" id="username" name="username" required>
            </div>

            <div>
                <label for="subject">Subject:</label>
                <input type="text" id="subject" name="subject" required>
            </div>

            <div>
                <label for="teacherClass">Class:</label>
                <input type="text" id="teacherClass" name="teacherClass" required>
            </div>

            <div>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div>
                <label for="confirmpassword">Confirm Password:</label>
                <input type="password" id="confirmpassword" name="confirmpassword" required>
            </div>

            <div>
                <input type="checkbox" id="showPassword" onclick="showpassword()"> Show Password
            </div>

            <button type="submit" class="submit-btn"><i class="fa-solid fa-plus"></i> Add Teacher</button>
        </form>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Subject</th>
                    <th>Class</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php
            include 'connection.php';
            $sql = "SELECT * FROM teacherstable";
            $result = mysqli_query($conn, $sql);
            while ($user = mysqli_fetch_assoc($result)):
            ?>
                <tr>
                    <td><?= htmlspecialchars($user['staffname']) ?></td>
                    <td><?= htmlspecialchars($user['staffusername']) ?></td>
                    <td><?= htmlspecialchars($user['staffsubject']) ?></td>
                    <td><?= htmlspecialchars($user['staffclass']) ?></td>
                    <td>
                        <a href="updateTeacher.php?id=<?= $user['id'] ?>" class="action-link">Edit</a> |
                        <a href="deleteTeacher.php?id=<?= $user['id'] ?>" class="action-link" onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
function showpassword(){
    let x = document.getElementById('password');
    let y = document.getElementById('confirmpassword');
    if(x.type === 'password' && y.type === 'password'){
        x.type = 'text';
        y.type = 'text';
    } else {
        x.type = 'password';
        y.type = 'password';
    }
}
</script>

</body>
</html>
