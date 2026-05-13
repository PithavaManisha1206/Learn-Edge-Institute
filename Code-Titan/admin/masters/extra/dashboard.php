<?php
// session_start();

// // Admin access only
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//     header('admin/');
//     exit;
// }

// include('../layouts/header.php');
// include ('../layouts/sidebar_admin.php');

include('../layouts/header.php');
include('../layouts/sidebar_admin.php');
?>

<!-- ===== DASHBOARD CONTENT ===== -->
<div class="main-content">

    <h1 class="page-title">Admin Dashboard</h1>

    <!-- ===== DASHBOARD CARDS ===== -->
    <div class="dashboard-cards">

        <div class="card">
            <h3>Total Students</h3>
            <p>1,250</p>
        </div>

        <div class="card">
            <h3>Total Parents</h3>
            <p>980</p>
        </div>

        <div class="card">
            <h3>Total Faculty</h3>
            <p>45</p>
        </div>

        <div class="card">
            <h3>Total Counselors</h3>
            <p>12</p>
        </div>

    </div>

    <!-- ===== QUICK LINKS ===== -->
    <div class="quick-links">
        <h2>Quick Actions</h2>

        <div class="links">
            <a href="/admin/students/index.php">Manage Students</a>
            <a href="/admin/parents/index.php">Manage Parents</a>
            <a href="/admin/faculty/index.php">Manage Faculty</a>
            <a href="/admin/counselors/index.php">Manage Counselors</a>
            <a href="/admin/courses/index.php">Manage Courses</a>
            <a href="/admin/users/index.php">Manage Users</a>
        </div>
    </div>

</div>

<?php require_once '../layouts/footer.php'; ?>

<!-- ===== DASHBOARD CSS ===== -->
<style>
.main-content {
    margin-left: 230px;
    padding: 25px;
    background: #f8fafc;
    min-height: 100vh;
}

.page-title {
    font-size: 26px;
    font-weight: 600;
    margin-bottom: 25px;
    color: #020617;
}

/* Cards */
.dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.card {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 18px rgba(0,0,0,0.06);
    text-align: center;
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-4px);
}

.card h3 {
    font-size: 15px;
    color: #64748b;
    margin-bottom: 10px;
}

.card p {
    font-size: 30px;
    font-weight: bold;
    color: #0ea5e9;
}

/* Quick links */
.quick-links {
    background: #ffffff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 18px rgba(0,0,0,0.06);
}

.quick-links h2 {
    font-size: 20px;
    margin-bottom: 20px;
    color: #020617;
}

.links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}

.links a {
    text-decoration: none;
    padding: 14px;
    background: #020617;
    color: #ffffff;
    border-radius: 8px;
    font-size: 14px;
    text-align: center;
    transition: 0.3s;
}

.links a:hover {
    background: #0ea5e9;
    color: #020617;
}

/* Responsive */
@media (max-width: 768px) {
    .main-content {
        margin-left: 0;
    }
}
</style>
