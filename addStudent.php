<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';
    
    $studentFistName = mysqli_real_escape_string($conn, $_POST['firstName']);
    $studentSurname = mysqli_real_escape_string($conn, $_POST['surname']);
    $studentOtherName = mysqli_real_escape_string($conn, $_POST['otherName']);
    $studentGender = mysqli_real_escape_string($conn, $_POST['gender']);
    $studentClassName = mysqli_real_escape_string($conn, $_POST['studentClass']);
    $studentAdmissionYear = mysqli_real_escape_string($conn, $_POST['admissionSession']);
    $examinationYear = mysqli_real_escape_string($conn, $_POST['examsSession']);   
    $currentTerm = mysqli_real_escape_string($conn, $_POST['term']);    
    $studentPwd = mysqli_real_escape_string($conn, $_POST['studentPassword']);  
     
    $sql = "INSERT INTO student_table(s_fname,s_sname,s_oname,s_gender,s_class,s_admission_session,s_exam_session,s_term, s_password )
            VALUES ('$studentFistName','$studentSurname','$studentOtherName','$studentGender','$studentClassName','$studentAdmissionYear','$examinationYear','$currentTerm','$studentPwd')";
    
    if (mysqli_query($conn, $sql)) {
        $message = "✅ Student added successfully.";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student - IMT Staff Secondary School</title>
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

    .message.success {
        background-color: #e3f8e6;
        color: #0c7a00;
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

    input:focus, select:focus {
        outline: none;
        border-color: #0057ff;
        box-shadow: 0 0 5px rgba(0,87,255,0.3);
    }

    .gender-group {
        display: flex;
        gap: 10px;
        margin-top: 8px;
        align-items: center;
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

    /* Table Section */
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
        text-align: left;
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
        font-weight: 500;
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

        header h1 {
            font-size: 0.9rem;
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
        <a href="addStudent.php" class="active"><i class="fa-solid fa-user-plus"></i> Add Student</a>
        <a href="addStaff.php"><i class="fa-solid fa-chalkboard-user"></i> Add Teacher</a>
        <a href="addClassMain.php"><i class="fa-solid fa-school"></i> Add Class</a>
        <a href="addSubject.php"><i class="fa-solid fa-book"></i> Add Subject</a>
        <a href="classPositionList.php"><i class="fa-solid fa-list"></i> Results</a>
        <a href="#" class="logout"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="page-title">Add New Student <i class="fas fa-user-plus"></i></div>

        <?php if (!empty($message)): ?>
            <div class="message <?= strpos($message, '✅') !== false ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="addStudent.php">
            <div>
                <label>First Name:</label>
                <input type="text" name="firstName" required placeholder="e.g Mike">
            </div>

            <div>
                <label>Surname:</label>
                <input type="text" name="surname" required placeholder="e.g Paul">
            </div>

            <div>
                <label>Other Name:</label>
                <input type="text" name="otherName" placeholder="e.g John">
            </div>

            <div>
                <label>Gender:</label>
                <div class="gender-group">
                    <label><input type="radio" name="gender" value="Male" required> Male</label>
                    <label><input type="radio" name="gender" value="Female"> Female</label>
                </div>
            </div>

            <div>
                <label>Class:</label>
                <input type="text" name="studentClass" required placeholder="e.g JSS1A">
            </div>

            <div>
                <label>Admission Session:</label>
                <input type="text" name="admissionSession" required placeholder="e.g 2022/2023">
            </div>

            <div>
                <label>Examination Session:</label>
                <input type="text" name="examsSession" required placeholder="e.g 2024/2025">
            </div>

            <div>
                <label>Student Password:</label>
                <input type="password" name="studentPassword" required>
            </div>

            <div>
                <label>Current Term:</label>
                <select name="term">
                    <option value="First">First Term</option>
                    <option value="Second">Second Term</option>
                    <option value="Third">Third Term</option>
                </select>
            </div>

            <button type="submit" class="submit-btn"><i class="fa-solid fa-plus"></i> Add Student</button>
        </form>

        <div class="table-section">
            <h3>Student List</h3>
            <?php
            include 'connection.php';
            $sql = "SELECT * FROM student_table";
            $result = mysqli_query($conn, $sql);
            ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th><th>First Name</th><th>Surname</th><th>Other Name</th><th>Gender</th>
                        <th>Class</th><th>Admission</th><th>Exam Session</th><th>Term</th><th>Password</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($user = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?= htmlspecialchars($user['s_id']) ?></td>
                        <td><?= htmlspecialchars($user['s_fname']) ?></td>
                        <td><?= htmlspecialchars($user['s_sname']) ?></td>
                        <td><?= htmlspecialchars($user['s_oname']) ?></td>
                        <td><?= htmlspecialchars($user['s_gender']) ?></td>
                        <td><?= htmlspecialchars($user['s_class']) ?></td>
                        <td><?= htmlspecialchars($user['s_admission_session']) ?></td>
                        <td><?= htmlspecialchars($user['s_exam_session']) ?></td>
                        <td><?= htmlspecialchars($user['s_term']) ?></td>
                        <td><?= htmlspecialchars($user['s_password']) ?></td>
                        <td>
                            <a href="updateStudent.php?id=<?= $user['s_id'] ?>" class="action-link">Edit</a> |
                            <a href="deleteStudent.php?id=<?= $user['s_id'] ?>" class="action-link" onclick="return confirm('Are you sure?')">Delete</a>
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
