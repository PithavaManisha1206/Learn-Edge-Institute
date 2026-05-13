<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', '/Code-Titan');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CODE TITAN | Coaching Management System</title>

    <!-- Responsive -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Main CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>../assets/css/style.css">
</head>

<body>

<!-- ===== TOP HEADER START ===== -->
<div class="top-header">

    <!-- Logo Section -->
    <div class="logo1">
        <img src="<?= BASE_URL ?>/assets/LearnEdge Institute.png" alt="">

    </div>

    <!-- User Info Section -->
    <div class="user-info">
        <?php if (isset($_SESSION['user_id'], $_SESSION['role'])): ?>

            <?php
                $roleLabels = [
                    'admin'     => 'Admin',
                    'faculty'   => 'Faculty',
                    'student'   => 'Student',
                    'counselor' => 'Counselor'
                ];

                $logoutPaths = [
                    'admin'     => BASE_URL . '/admin/login.php',
                    'faculty'   => BASE_URL . '/faculty/faculty_login.php',
                    'student'   => BASE_URL . '/student/login.php',
                    'counselor' => BASE_URL . '/counselor/login.php'
                ];

                $role      = $_SESSION['role'];
                $roleName  = $roleLabels[$role] ?? 'User';
                $logoutUrl = $logoutPaths[$role] ?? BASE_URL . '/logout.php';
            ?>

            Welcome,
            <strong><?= htmlspecialchars($_SESSION['name']); ?></strong>
            <span class="role">(<?= $roleName; ?>)</span>
            |
            <a href="<?= $logoutUrl; ?>"
               class="logout"
               onclick="return confirm('Are you sure you want to logout?');">
                Logout
            </a>

        <?php endif; ?>
    </div>

</div>
<!-- ===== TOP HEADER END ===== -->

<!-- ===== MAIN WRAPPER START ===== -->
<div class="main-wrapper">
