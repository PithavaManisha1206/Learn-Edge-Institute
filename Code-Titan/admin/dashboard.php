<?php

session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../admin/login.php");
    exit;
}


include('../layouts/header.php');
include('../layouts/sidebar_admin.php');
include('../config/connect.php');

/* DASHBOARD COUNTS */
$courses     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM courses"))['t'];
$batches     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM batches"))['t'];
$inquiries   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM inquiries"))['t'];
$subjects    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM subjects"))['t'];
$counselors  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM counselor_profiles"))['t'];
$faculty     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM faculty_profiles"))['t'];
$payments    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM fee_payments"))['t'];
?>


<div class="main-content" style="padding:20px;">
    
        <div class="quick-links" >
            <h2>⚡ Quick Actions</h2>

            <div class="links">
                <a href="../admin/masters/course/list.php">📘 Courses</a>
                <a href="../admin/masters/batch/list.php">📋 Batches</a>
                <a href="../admin/masters/subject/list.php">📚 Subjects</a>
                <a href="../counselor/inquiries/list.php">📝 Inquiries</a>
                <a href="../users/counselor/list.php">👨‍💼 Counselors</a>
                <a href="../users/faculty/list.php">👩‍🏫 Faculty</a>
                <a href="../fee_payments/list.php">💰 Fee Payments</a>
            </div>
        </div>
   <div class="dashboard">
   <center> <h1>Admin Dashboard</h1></center>

    <div class="cards">

        <div class="card">
            <div class="card-text">
                <h3>Total Courses</h3>
                <span>Active & Inactive</span>
            </div>
            <p><?= $courses ?></p>
        </div>

        <div class="card">
            <div class="card-text">
                <h3>Total Batches</h3>
                <span>All batches</span>
            </div>
            <p><?= $batches ?></p>
        </div>

        <div class="card">
            <div class="card-text">
                <h3>Total Subjects</h3>
                <span>Course subjects</span>
            </div>
            <p><?= $subjects ?></p>
        </div>

        <div class="card">
            <div class="card-text">
                <h3>Total Inquiries</h3>
                <span>Student inquiries</span>
            </div>
            <p><?= $inquiries ?></p>
        </div>

        <div class="card">
            <div class="card-text">
                <h3>Counselors</h3>
                <span>Staff counselors</span>
            </div>
            <p><?= $counselors ?></p>
        </div>

        <div class="card">
            <div class="card-text">
                <h3>Faculty</h3>
                <span>Teaching staff</span>
            </div>
            <p><?= $faculty ?></p>
        </div>

        <div class="card">
            <div class="card-text">
                <h3>Fee Payments</h3>
                <span>Total receipts</span>
            </div>
            <p><?= $payments ?></p>
        </div>

    </div>
</div>
</div>
<?php include('../layouts/footer.php'); ?>
