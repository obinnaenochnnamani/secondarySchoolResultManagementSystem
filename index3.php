<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secondary School | Home</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        a { text-decoration: none; }

        /* ------------ NAVBAR ------------ */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            background: #003366;
            color: white;
            flex-wrap: wrap;
        }

        .logo-area {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-area img {
            width: 45px;
            height: 45px;
            border-radius: 50%;
        }

        .logo-area span {
            font-size: 20px;
            font-weight: bold;
        }

        .navbar ul {
            list-style: none;
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .navbar ul li a {
            color: white;
            font-size: 15px;
            font-weight: 500;
        }

        .navbar ul li a:hover {
            color: #ffcc00;
        }

        /* ------------ SLIDESHOW HERO ------------ */
        .slideshow-container {
            position: relative;
            height: 75vh;
            width: 100%;
            overflow: hidden;
        }

        .slide {
            position: absolute;
            height: 100%;
            width: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
        }

        .slide.active {
            opacity: 1;
        }

        .hero-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            text-align: center;
            text-shadow: 0 0 12px rgba(0,0,0,0.7);
            padding: 20px;
            width: 90%;
        }

        .hero-text h1 {
            font-size: 42px;
            margin-bottom: 10px;
        }

        .hero-text p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .hero-text .btn {
            padding: 12px 20px;
            background: #ffcc00;
            color: #003366;
            border-radius: 5px;
            font-weight: bold;
        }

        /* ------------ SECTIONS ------------ */
        section {
            padding: 40px 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #003366;
        }

        .about, .vision-mission, .academics, .news-events {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 30px;
        }

        /* ------------ VISION & MISSION ------------ */
        .vm-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .vm-box {
            background: #f8fbff;
            padding: 20px;
            border-left: 4px solid #003366;
            border-radius: 5px;
        }

        /* ------------ ACADEMICS ------------ */
        .courses {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 20px;
        }

        .course-card {
            background: #eef3f8;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.08);
        }

        /* ------------ NEWS & EVENTS ------------ */
        .news-list {
            display: grid;
            gap: 20px;
        }

        .news-item {
            background: #f7faff;
            padding: 20px;
            border-left: 4px solid #ff9900;
            border-radius: 5px;
        }

        footer {
            background: #003366;
            color: white;
            text-align: center;
            padding: 20px;
        }

        /* ------------ RESPONSIVE ------------ */
        @media(max-width: 600px) {
            .hero-text h1 { font-size: 28px; }
            .hero-text p { font-size: 16px; }
            .logo-area span { font-size: 18px; }
            .logo-area img { width: 35px; height: 35px; }
        }
    </style>

</head>
<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo-area">
            <img src="logo.png" alt="School Logo">
            <span>Bright Future Secondary School</span>
        </div>

        <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#academics">Academics</a></li>
            <li><a href="#news">News & Events</a></li>
            <li><a href="#admission">Admission</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </div>

    <!-- SLIDESHOW HERO -->
    <div class="slideshow-container">

        <!-- Add your hero images here -->
        <div class="slide active" style="background-image: url('slide1.jpg');"></div>
        <div class="slide" style="background-image: url('slide2.jpg');"></div>
        <div class="slide" style="background-image: url('slide3.jpg');"></div>

        <div class="hero-text">
            <h1>Welcome to Bright Future Secondary School</h1>
            <p>Building disciplined, knowledgeable, and future-ready students.</p>
            <a href="#admission" class="btn">Enroll Now</a>
        </div>

    </div>

    <script>
        let slides = document.querySelectorAll('.slide');
        let index = 0;

        function changeSlide() {
            slides[index].classList.remove('active');
            index = (index + 1) % slides.length;
            slides[index].classList.add('active');
        }

        setInterval(changeSlide, 5000); // Change image every 5 seconds
    </script>

</body>
</html>
