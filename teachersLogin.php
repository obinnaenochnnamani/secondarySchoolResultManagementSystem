<?php
session_start();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['userPassword'];

    $sql = "SELECT * FROM teacherstable WHERE staffusername = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['staffpassword'])) {
            $_SESSION['teacherId'] = $row['id'];
            $_SESSION['teacherUsername'] = $row['staffusername'];
            $_SESSION['teacherName'] = $row['staffname'];
            $_SESSION['currentTerm'] = $row['current_term'];
            $_SESSION['currentYear'] = $row['current_year'];
            $_SESSION['teacherSubject'] = $row['staffsubject'];
            $_SESSION['teacherClass'] = $row['staffclass'];
            header('Location:teachersDashboard.php');
            exit();
        } else {
            $message = 'Invalid username or password.';
        }
    } else {
        $message = 'Invalid username or password.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Teacher Login | IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    body {
        margin: 0;
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(to right, #f8f8f8, #ececec);
        height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .login-container {
        background-color: #fff;
        padding: 40px 30px;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        width: 360px;
        text-align: center;
    }

    .login-container h2 {
        color: #b71c1c;
        margin-bottom: 8px;
    }

    .login-container p.institution {
        font-size: 13px;
        color: #555;
        margin-bottom: 25px;
        font-weight: bold;
    }

    .form-group {
        margin-bottom: 15px;
        text-align: left;
    }

    label {
        font-size: 14px;
        color: #333;
    }

    input {
        width: 100%;
        padding: 10px;
        border: 1px solid #b71c1c;
        border-radius: 6px;
        margin-top: 5px;
        font-size: 14px;
    }

    input:focus {
        outline: none;
        border-color: #e53935;
        box-shadow: 0 0 3px rgba(229,57,53,0.4);
    }

    button {
        width: 100%;
        padding: 10px;
        background: #b71c1c;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-size: 16px;
        cursor: pointer;
        margin-top: 10px;
    }

    button:hover {
        background: #e53935;
        transition: 0.3s;
    }

    .forgot-link {
        margin-top: 12px;
    }

    .forgot-link a {
        text-decoration: none;
        color: #b71c1c;
        font-size: 13px;
    }

    .forgot-link a:hover {
        text-decoration: underline;
    }

    .error {
        color: #d32f2f;
        background: #ffebee;
        padding: 10px;
        border-left: 4px solid #c62828;
        border-radius: 6px;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .login-header i {
        color: #b71c1c;
        font-size: 35px;
        margin-bottom: 10px;
    }
</style>
</head>
<body>

<div class="login-container">
    <div class="login-header">
        <i class="fa-solid fa-user-tie"></i>
        <h2>Teacher Login</h2>
        <p class="institution">IHECHUKWU MADUBUIKE INSTITUTE OF TECHNOLOGY STAFF SECONDARY SCHOOL</p>
    </div>

    <?php if (!empty($message)): ?>
        <div class="error"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="POST" action="teachersLogin.php">
        <div class="form-group">
            <label for="username"><i class="fa-solid fa-user"></i> Username</label>
            <input type="text" id="username" name="username" required>
        </div>

        <div class="form-group">
            <label for="userPassword"><i class="fa-solid fa-lock"></i> Password</label>
            <input type="password" id="userPassword" name="userPassword" required>
        </div>

        <button type="submit"><i class="fa-solid fa-right-to-bracket"></i> Login</button>

        <div class="forgot-link">
            <a href="#">Forgot Password?</a>
        </div>
    </form>
</div>

</body>
</html>
