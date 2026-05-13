<?php
// Faculty only access
if (!isset($_SESSION['faculty_id'])) {
    header("Location: /Code-titan/faculty/faculty_login.php");
    exit();
}

?>

<!-- ===== FACULTY SIDEBAR ===== -->
<div class="sidebar">

    <h3>Main</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/faculty/dashboard.php">Dashboard</a></li>
    </ul>

    <h3>Academics</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/faculty/attendance/attendance-batch.php">Mark Attendance</a></li>
        <li><a href="<?= BASE_URL?>/faculty/demo/schedule.php">Demo Classes</a></li>
    </ul>

    <h3>Study Material</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/faculty/materials/upload.php">Upload Material</a></li>
        <li><a href="<?= BASE_URL?>/faculty/materials/list.php">Material List</a></li>
    </ul>

    <h3>Reports</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/faculty/attendance/attendance-batch.php">Batch Attendance</a></li>
    </ul>

    <h3>Profile</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/faculty/profile/view.php">My Profile</a></li>
        <li><a href="<?= BASE_URL?>/faculty/profile/update.php">Update Profile</a></li>
    </ul>

</div>

<!-- ===== SIDEBAR CSS ===== -->
