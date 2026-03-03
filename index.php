<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>IMIT Staff Secondary School - Result Management System</title>
  <link rel="stylesheet" href="fontawesome/css/all.min.css">
  <style>
    /* ===== General Page Setup ===== */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: "Segoe UI", Arial, sans-serif;
      background: url('imitss_image/school_bg.jpg') no-repeat center center/cover;
      color: #fff;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* ===== Overlay ===== */
    .overlay {
      background: rgba(0, 0, 80, 0.7);
      position: absolute;
      width: 100%;
      height: 100%;
      top: 0;
      left: 0;
      z-index: 1;
    }

    /* ===== Banner ===== */
    .banner {
      background-color: rgba(0, 87, 255, 0.9);
      color: white;
      padding: 15px 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 15px;
      border-bottom: 3px solid #0040cc;
      z-index: 2;
      position: relative;
    }

    .banner img {
      width: 70px;
      height: 70px;
      object-fit: contain;
    }

    .banner h1 {
      font-size: 24px;
      font-weight: bold;
      text-transform: uppercase;
      text-align: center;
      line-height: 1.3;
    }

    /* ===== Main Section ===== */
    .main-container {
      position: relative;
      z-index: 2;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      flex-grow: 1;
      text-align: center;
      padding: 20px;
    }

    .main-container h2 {
      font-size: 30px;
      margin-bottom: 10px;
      letter-spacing: 1px;
      text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
    }

    .main-container p {
      font-size: 18px;
      margin-bottom: 30px;
      color: #e0e0e0;
      max-width: 600px;
      line-height: 1.5;
    }

    /* ===== Buttons ===== */
    .btn-container {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: center;
    }

    .btn {
      background-color: #fff;
      color: #0057ff;
      border: none;
      padding: 14px 28px;
      font-size: 16px;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
      text-decoration: none;
      transition: all 0.3s ease;
      box-shadow: 0 3px 10px rgba(0,0,0,0.2);
    }

    .btn:hover {
      background-color: #0057ff;
      color: white;
      transform: scale(1.05);
    }

    /* ===== Footer ===== */
    footer {
      text-align: center;
      background-color: rgba(0, 0, 80, 0.85);
      color: #ccc;
      padding: 12px;
      font-size: 14px;
      z-index: 2;
      position: relative;
    }

    /* ===== Responsive ===== */
    @media (max-width: 768px) {
      .banner h1 {
        font-size: 18px;
      }

      .btn {
        width: 100%;
        max-width: 260px;
      }

      .main-container h2 {
        font-size: 24px;
      }
    }
  </style>
</head>
<body>

  <!-- Overlay for readability -->
  <div class="overlay"></div>

  <!-- ===== School Banner ===== -->
  <div class="banner">
    <img src="imitss_image/IMIT_logo.png" alt="IMIT Logo">
    <h1>Ihechukwu Madubuike Institute of Technology<br>Staff Secondary School</h1>
  </div>

  <!-- ===== Main Content ===== -->
  <div class="main-container">
    <h2>Result Management System</h2>
    <p>Welcome to the official Result Management System of IMIT Staff Secondary School.  
    Students and teachers can securely access and manage results with ease and efficiency.</p>

    <div class="btn-container">
      <a href="studentLogin.php" class="btn"><i class="fas fa-user-graduate"></i> Student Portal</a>
      <a href="teachersLogin.php" class="btn"><i class="fas fa-chalkboard-teacher"></i> Teacher Portal</a>
    </div>
  </div>

  <!-- ===== Footer ===== -->
  <footer>
    &copy; <?php echo date('Y'); ?> IMIT Staff Secondary School | Powered by ICT Unit
  </footer>

</body>
</html>
