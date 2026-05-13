<?php
// Admin only
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//     header('Location: /no-access.php');
//     exit;
// }

// define('BASE_URL', '/code-titan');

?>

<!-- ===== ADMIN SIDEBAR ===== -->
<div class="sidebar">
   

    <h3>Main</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/admin/dashboard.php">Dashboard</a></li>
    </ul>

    <h3>Masters</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/admin/masters/course/list.php">Courses</a></li>
        <li><a href="<?= BASE_URL?>/admin/masters/subject/list.php">Subjects</a></li>
        <li><a href="<?= BASE_URL?>/admin/masters/batch/list.php">Batches</a></li>
        <li><a href="<?= BASE_URL?>/admin/masters/counselor/list.php">Counselor</a></li>
        <li><a href="<?= BASE_URL?>/admin/masters/faculty/list.php">Faculty</a></li>
    </ul>

    <!-- <h3>Attendance</h3>
    <ul>
        <li><a href="/admin/attendance/faculty_list.php">Dashboard</a></li>
    </ul> -->

    <h3>Attendance</h3>
    <ul>
        <li><a href="<?= BASE_URL ?>/admin/attendance/attendance-dashboard.php">Dashboard</a></li>
    </ul>




    <h3>Blog</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/admin/blogs/blog-add.php">Add new blog</a></li>
        <li><a href="<?= BASE_URL?>/admin/blogs/blog-list.php">blog list</a></li>
    </ul>
    <h3>Reports</h3>
    <ul>
        <li><a href="<?= BASE_URL?>/admin/reports/academic-reports.php">Admissions</a></li>
        <li><a href="<?= BASE_URL?>/admin/reports/fee-finance-reports.php">Fees</a></li>
        <li><a href="<?= BASE_URL?>/admin/reports/attendance-reports.php">Attendance</a></li>
        <li><a href="<?= BASE_URL?>/admin/reports/attendance-reports.php">Inquiries</a></li>
        <li><a href="<?= BASE_URL?>/admin/reports/faculty-reports.php">Faculty</a></li>
        <li><a href="<?= BASE_URL?>/admin/reports/student-reports.php">Student</a></li>
        <li><a href="<?= BASE_URL?>/admin/reports/user-report.php">Users</a></li>
        <li><a href="<?= BASE_URL?>/admin/reports/study-material-reports.php">Study</a></li>
          <li><a href="<?= BASE_URL?>/admin/reports/demo-reports.php">Demo</a></li>
    </ul>

</div>

<!-- ===== SIDEBAR CSS ===== -->
