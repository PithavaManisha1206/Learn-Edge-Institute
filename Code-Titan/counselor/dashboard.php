<?php
include('../config/connect.php');

session_start();
if (!isset($_SESSION['counselor_id'])) {
    header("Location: ../counselor/login.php");
    exit();
}

if (!isset($_SESSION['admin_id']) && !isset($_SESSION['counselor_id'])) {
    // Redirect to login page if not logged in
    header("Location: ../counselor/login.php");
    exit();
}

include('../layouts/header.php');
include('../layouts/sidebar_counselor.php');

// TOTAL INQUIRIES
$totalInquiries = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM inquiries")
)['total'];

// TOTAL FOLLOW-UPS
$totalFollowups = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM inquiry_followups")
)['total'];
?>

<div class="main-content">

    <h1 class="page-title">📊 Inquiries Dashboard</h1>

    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Inquiries</h3>
            <p><?= $totalInquiries ?></p>
        </div>

        <div class="card">
            <h3>Total Follow-ups</h3>
            <p><?= $totalFollowups ?></p>
        </div>

    </div>

    <div class="quick-links">
        <h2>⚡ Quick Actions</h2>
        <div class="links">
            <a href="inquiries/list.php">📋 View All Inquiries</a>
            <a href="inquiries/new.php">➕ Add New Inquiry</a>
            <a href="inquiries/report.php">📈 Inquiry Report</a>
        </div>
    </div>

</div>

<?php require_once '../layouts/footer.php'; ?>
