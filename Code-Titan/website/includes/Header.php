<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>K P Institute</title>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f4f6f8;
        }

        header {
            background: linear-gradient(90deg, #0a1f44, #0b2c5f, #123a7a);
            padding: 16px 0;
            box-shadow: 0 4px 14px rgba(0,0,0,0.3);
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* ===== LOGO ===== */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo img {
            height: 48px;
            width: auto;
        }

        .logo h1 {
            margin: 0;
            font-size: 27px;
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        /* ===== NAV ===== */
        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
        }

        nav ul li {
            margin: 0 8px;
        }

        nav ul li a {
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            padding: 9px 18px;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        nav ul li a:hover {
            background-color: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        nav ul li a.active {
            background-color: #ffffff;
            color: #0b2c5f;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .logo img {
                height: 40px;
            }

            nav ul {
                margin-top: 12px;
                flex-wrap: wrap;
                justify-content: center;
            }

            nav ul li {
                margin: 6px;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="container">
        <div class="logo">
            <img src="../assets/LearnEdge.png" alt=" ">
            
        </div>

        <nav>
            <ul>
                <li><a href="Home.php">Home</a></li>
                <li><a href="About.php">About</a></li>
                <li><a href="Courses.php">Courses</a></li>
                <li><a href="Blog.php">Blog</a></li>
                <li><a href="Contact.php">Contact</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </nav>
    </div>
</header>

</body>
</html>
