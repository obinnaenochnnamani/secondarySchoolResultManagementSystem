<?php
session_start();

if (!isset($_SESSION['studentId'])) {
    header('Location:studentLogin.php');
    exit();
}


// echo $_SESSION['firstName'];
// echo $_SESSION['surname'];
// echo $_SESSION['currentSession'];
      $s_studentID= $_SESSION['studentId'];
      $s_firstName= $_SESSION['firstName'];
      $s_surname= $_SESSION['surname'];
      $s_otherName=$_SESSION['otherName'];
      $s_class= $_SESSION['studentClass'] ;
      $s_current_session=$_SESSION['currentSession'];
      $s_current_term= $_SESSION['currentTerm'] ;
?>







<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard</title>
<link rel='stylesheet' href='fontawesome/css/all.min.css'>
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Segoe UI', Tahoma, sans-serif;
    }

    body {
        display: flex;
        min-height: 100vh;
        background: #f4f4f4;
        transition: background 0.3s, color 0.3s;
    }

    body.dark {
        background: #1e1e1e;
        color: #fff;
    }

    .sidebar {
        width: 250px;
        background: #333;
        color: #fff;
        transition: width 0.3s;
        overflow: hidden;
    }

    .sidebar.collapsed {
        width: 70px;
    }

    .sidebar h2 {
        text-align: center;
        padding: 20px;
        font-size: 20px;
        background: #222;
    }

    .sidebar ul {
        list-style: none;
    }

    .sidebar ul li {
        padding: 15px 20px;
        border-bottom: 1px solid #444;
        display: flex;
        align-items: center;
        gap: 15px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .sidebar ul li:hover {
        background: #444;
    }

    .sidebar ul li i {
        font-size: 18px;
    }

    .sidebar.collapsed ul li span {
        display: none;
    }

    .main-content {
        flex: 1;
        padding: 20px;
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .toggle-btn {
        font-size: 22px;
        cursor: pointer;
    }

    .dark-mode-toggle {
        cursor: pointer;
        background: #333;
        color: #fff;
        padding: 8px 12px;
        border-radius: 5px;
        font-size: 14px;
    }

    body.dark .dark-mode-toggle {
        background: #fff;
        color: #333;
    }

    .cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
    }

    .card {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s, background 0.3s;
    }

    .card:hover {
        transform: translateY(-5px);
    }

    body.dark .card {
        background: #2c2c2c;
    }

    .card i {
        font-size: 40px;
        margin-bottom: 10px;
        color: #4CAF50;
    }

    .card h3 {
        font-size: 18px;
        margin-bottom: 10px;
    }

    .card p {
        font-size: 14px;
    }

    @media(max-width: 768px) {
        .sidebar {
            position: fixed;
            left: -250px;
            height: 100%;
            top: 0;
            z-index: 1000;
        }

        .sidebar.active {
            left: 0;
        }

        .main-content {
            margin-left: 0;
        }
    }
</style>
</head>
<body>
    <div class="sidebar" id="sidebar">
        <h2>Dashboard</h2>
        <ul>
            <li><i class="fa fa-home"></i> <span>Home</span></li>
            <li><i class="fa fa-graduation-cap"></i> <span>Check Result</span></li>
            <li><i class="fa fa-user"></i> <span>Profile</span></li>
            <a href="studentLogout.php"><li><i class="fa fa-sign-out"></i> <span>Logout</span></li></a>
            
            <div class="adminCardM">
             
        </div>
        </ul>
    </div>
    
    

    <div class="main-content">
        <div class="top-bar">
            <span class="toggle-btn" id="toggle-btn"><i class="fa fa-bars"></i></span>
            <button class="dark-mode-toggle" id="darkModeToggle">Toggle Dark Mode</button>
        </div>

        <h1>Welcome <?php echo $s_firstName; ?></h1>
        <div class="cards">
            <div class="card">
                <i class="fa fa-graduation-cap"></i>
                <h3>Check Result</h3>
                
                <p><a href="studentCheckResult.php?id=<?= $s_studentID ?>">View your academic results instantly.</a>
                    </p>
            </div>
            <div class="card">
                <i class="fa fa-user"></i>
                <h3>Profile</h3>
                <p><a href="profile.php?id=<?= $s_studentID ?>">Update your personal information.</a>
                    </p>
                
            </div>
            <div class="card">
                <i class="fa fa-chart-line"></i>
                <h3>Performance</h3>
                <p><a href="ai_performance.php?id=<?= $s_studentID ?>">Analyze your progress in detail.</a>
                </p>
                
                
            </div>
            <div class="card">
                <i class="fa fa-comments"></i>
                <h3>Feedback</h3>
                <p><a href="ai_poweredPerformance.php?id=<?= $s_studentID ?>">Read AI-powered performance feedback.</a>
                </p>
                
                
            </div>
        </div>
    </div>

<script>
    const toggleBtn = document.getElementById('toggle-btn');
    const sidebar = document.getElementById('sidebar');
    const darkModeToggle = document.getElementById('darkModeToggle');
    const body = document.body;

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('collapsed');
    });

    darkModeToggle.addEventListener('click', () => {
        body.classList.toggle('dark');
    });
</script>
</body>
</html>
