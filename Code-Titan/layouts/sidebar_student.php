<?php
// Student only access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header('Location: /no-access.php');
    exit;
}
?>

<!-- ===== STUDENT SIDEBAR ===== -->
<div class="sidebar">

    <h3>Main</h3>
    <ul>
        <li><a href="../student/dashboard.php">Dashboard</a></li>
    </ul>

    <h3>Academics</h3>
    <ul>
        <li><a href="../student/profile.php">My Profile</a></li>
        <li><a href="../student/attendance.php">My Attendance</a></li>
        <li><a href="../student/assignments.php">Study materials</a></li>
    </ul>

    <h3>Fees</h3>
    <ul>
        <li><a href="../student/fees.php">Fee Details</a></li>
    </ul>

</div>

<!-- ===== SIDEBAR CSS ===== -->
