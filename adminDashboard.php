<?php
session_start();

if (!isset($_SESSION['staff_id'])) {
    header('Location: adminLogin.php');
    exit();
}
?>                       

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard - IMIT Staff Secondary School</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
    body {
        margin: 0;
        font-family: "Poppins", sans-serif;
        background-color: #f5f7ff;
    }

    /* Header Banner */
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
        height: 45px;
        width: 45px;
        border-radius: 50%;
        background-color: white;
        object-fit: cover;
    }

    header h1 {
        font-size: 1rem;
        margin: 0;
        font-weight: 600;
        letter-spacing: 0.3px;
    }

    header .logout-btn {
        background-color: white;
        color: #0057ff;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        font-weight: 500;
        cursor: pointer;
        transition: 0.3s ease;
    }

    header .logout-btn:hover {
        background-color: #0042cc;
        color: white;
    }

    /* Dashboard Layout */
    .dashboard {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        padding: 40px 20px;
        gap: 20px;
    }

    .card {
        background-color: white;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        width: 240px;
        text-align: center;
        transition: transform 0.2s ease, box-shadow 0.3s ease;
        cursor: pointer;
        overflow: hidden;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    }

    .card-header {
        background-color: #0057ff;
        color: white;
        padding: 20px;
        font-size: 2rem;
    }

    .card-body {
        padding: 20px;
    }

    .card-body a {
        color: #0057ff;
        text-decoration: none;
        font-weight: 500;
    }

    .card-body a:hover {
        text-decoration: underline;
    }

    /* Sidebar for large screens */
    .sidebar {
        position: fixed;
        left: 0;
        top: 70px;
        width: 220px;
        height: calc(100% - 70px);
        background-color: #0047d4;
        color: white;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .sidebar .profile {
        text-align: center;
        margin-bottom: 20px;
    }

    .sidebar img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        border: 3px solid white;
    }

    .sidebar h3 {
        font-size: 1rem;
        margin: 10px 0 0;
    }

    .sidebar a {
        color: white;
        text-decoration: none;
        padding: 10px 0;
        display: block;
        transition: background-color 0.3s ease;
    }

    .sidebar a:hover {
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 5px;
    }

    /* Adjust dashboard with sidebar */
    .dashboard-content {
        margin-left: 240px;
    }

    /* Responsive Mobile View */
    @media (max-width: 768px) {
        .sidebar {
            display: none;
        }
        header h1 {
            font-size: 0.9rem;
            text-align: center;
        }
        .dashboard-content {
            margin-left: 0;
        }
        .card {
            width: 90%;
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
    <form action="adminLogout.php" method="POST" style="margin:0;">
        <button type="submit" class="logout-btn"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
    </form>
</header>

<!-- Sidebar -->
<div class="sidebar">
    <div class="profile">
        <img src="imitss_image/img1.png" alt="Profile Picture">
        <h3><?= htmlspecialchars($_SESSION['username']) ?></h3>
        <p style="color: #cce0ff;">Administrator</p>
    </div>

    <a href="#"><i class="fa-solid fa-home"></i> Dashboard</a>
    <a href="#"><i class="fa-solid fa-user-gear"></i> Settings</a>
    <a href="#"><i class="fa-solid fa-id-card"></i> Profile</a>
    <a href="#"><i class="fa-solid fa-circle-info"></i> Help</a>
</div>

<!-- Main Dashboard Content -->
<div class="dashboard-content">
    <div class="dashboard">

        <div class="card">
            <div class="card-header"><i class="fa-solid fa-user-graduate"></i></div>
            <div class="card-body">
                <a href="addStudent.php" target="_blank">Add / Manage Students</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fa-solid fa-chalkboard-teacher"></i></div>
            <div class="card-body">
                <a href="addStaff.php" target="_blank">Add / Manage Teachers</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fa-solid fa-school"></i></div>
            <div class="card-body">
                <a href="addClassMain.php" target="_blank">Add / Manage Classes</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fa-solid fa-book-open"></i></div>
            <div class="card-body">
                <a href="addSubject.php" target="_blank">Add / Manage Subjects</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fa-solid fa-list"></i></div>
            <div class="card-body">
                <a href="classPositionList.php" target="_blank">View / Manage Results</a>
            </div>
        </div>

        <div class="card">
            <div class="card-header"><i class="fa-solid fa-gear"></i></div>
            <div class="card-body">
                <a href="updateTermYear.php" target="_blank">Update Term / Session</a>
            </div>
        </div>

    </div>
</div>

</body>
</html>
