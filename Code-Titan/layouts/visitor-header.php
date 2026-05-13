<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CODE TITAN Coaching Institute</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- ===== VISITOR HEADER CSS ===== -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
        }

        body {
            background: #f8fafc;
            color: #1e293b;
        }

        /* Header */
        .visitor-header {
            background: #020617;
            color: #ffffff;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 6px rgba(0,0,0,0.3);
        }

        .header-container {
            max-width: 1200px;
            margin: auto;
            padding: 15px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* Logo */
        .logo {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .logo span {
            color: #38bdf8;
        }

        /* Navigation */
        .nav-links {
            display: flex;
            list-style: none;
            gap: 25px;
        }

        .nav-links li a {
            color: #e5e7eb;
            text-decoration: none;
            font-size: 15px;
            padding: 6px 0;
            transition: 0.3s;
        }

        .nav-links li a:hover {
            color: #38bdf8;
            border-bottom: 2px solid #38bdf8;
        }

        /* Auth Buttons */
        .auth-buttons a {
            text-decoration: none;
            margin-left: 15px;
            padding: 7px 16px;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-login {
            color: #38bdf8;
            border: 1px solid #38bdf8;
        }

        .btn-login:hover {
            background: #38bdf8;
            color: #020617;
        }

        .btn-register {
            background: #38bdf8;
            color: #020617;
            font-weight: 600;
        }

        .btn-register:hover {
            background: #0ea5e9;
        }

        /* Mobile Menu */
        .menu-toggle {
            display: none;
            font-size: 26px;
            cursor: pointer;
        }

        @media (max-width: 768px) {
            .nav-links {
                position: absolute;
                top: 65px;
                left: 0;
                width: 100%;
                background: #020617;
                flex-direction: column;
                display: none;
            }

            .nav-links li {
                text-align: center;
                padding: 15px 0;
                border-top: 1px solid #1e293b;
            }

            .nav-links.show {
                display: flex;
            }

            .auth-buttons {
                display: none;
            }

            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>

<body>

<!-- ===== VISITOR HEADER ===== -->
<header class="visitor-header">
    <div class="header-container">

        <div class="logo">
            CODE <span>TITAN</span>
        </div>

        <div class="menu-toggle" onclick="toggleMenu()">☰</div>

        <ul class="nav-links" id="navMenu">
            <li><a href="/index.php">Home</a></li>
            <li><a href="/about.php">About</a></li>
            <li><a href="/courses.php">Courses</a></li>
            <li><a href="/contact.php">Contact</a></li>
        </ul>

        <div class="auth-buttons">
            <a href="/login.php" class="btn-login">Login</a>
            <a href="/register.php" class="btn-register">Register</a>
        </div>

    </div>
</header>

<!-- ===== MOBILE MENU SCRIPT ===== -->
<script>
    function toggleMenu() {
        document.getElementById('navMenu').classList.toggle('show');
    }
</script>
