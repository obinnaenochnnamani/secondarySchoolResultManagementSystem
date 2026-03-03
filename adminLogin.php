<?php
session_start();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    include 'connection.php';

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM staff WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) {
            // Successful login
            $_SESSION['staff_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['currentTerm'] = $row['current_term'];
            $_SESSION['currentYear'] = $row['current_year'];
            header('Location: adminDashboard.php');
            exit();
        } else {
            $message = 'Invalid username or password.';
        }
    } else {
        $message = 'Invalid username or password.';
    }
}
// include 'header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Staff Login - IMT Staff Secondary School</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background-color: #f0f4ff;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Header / Banner */
    header {
        width: 100%;
        background-color: #0057ff;
        color: white;
        padding: 15px 0;
        text-align: center;
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    header img {
        height: 50px;
        width: 50px;
        border-radius: 50%;
        background-color: white;
        object-fit: cover;
    }

    header h1 {
        font-size: 1.2rem;
        margin: 0;
        letter-spacing: 0.5px;
    }

    /* Login Container */
    .login-container {
        background-color: #fff;
        width: 90%;
        max-width: 400px;
        margin-top: 50px;
        padding: 30px 25px;
        border-radius: 10px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    .login-container h2 {
        text-align: center;
        color: #0057ff;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .login-container label {
        font-weight: 500;
        display: block;
        margin-bottom: 5px;
        color: #333;
    }

    .login-container input {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 1rem;
        outline: none;
        transition: 0.3s ease;
    }

    .login-container input:focus {
        border-color: #0057ff;
        box-shadow: 0 0 4px rgba(0, 87, 255, 0.3);
    }

    .login-container button {
        width: 100%;
        background-color: #0057ff;
        color: white;
        padding: 10px;
        border: none;
        border-radius: 6px;
        font-size: 1.1rem;
        cursor: pointer;
        transition: background-color 0.3s ease;
    }

    .login-container button:hover {
        background-color: #0042cc;
    }

    .login-container a {
        text-decoration: none;
        color: #0057ff;
        font-size: 0.9rem;
    }

    .login-container p {
        text-align: center;
        margin-top: 10px;
    }

    /* Error Message */
    .error-message {
        color: red;
        text-align: center;
        font-weight: 500;
        margin-bottom: 10px;
    }

    /* Responsive */
    @media (max-width: 600px) {
        header h1 {
            font-size: 1rem;
            text-align: center;
        }
        header img {
            height: 40px;
            width: 40px;
        }
        .login-container {
            padding: 20px;
        }
    }
</style>
</head>
<body>

<header>
    <img src="logo-placeholder.png" alt="School Logo">
    <h1><i class="fa-solid fa-school"></i> Ihechukwu Madubuike Institute of Technology Staff Secondary School</h1>
</header>

<div class="login-container">
    <h2><i class="fa-solid fa-user-shield"></i> Admin Login</h2>

    <?php if (!empty($message)): ?>
    <p class="error-message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="adminLogin.php">
        <label for="username"><i class="fa-solid fa-user"></i> Username</label>
        <input type="text" id="username" name="username" required>

        <label for="password"><i class="fa-solid fa-lock"></i> Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit"><i class="fa-solid fa-right-to-bracket"></i> Login</button>

        <p><a href="#"><i>Forgotten Password?</i></a></p>
    </form>
</div>

</body>
</html>
