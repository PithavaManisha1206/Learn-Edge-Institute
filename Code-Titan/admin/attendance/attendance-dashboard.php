<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

$today = date('Y-m-d');

/* Total Faculty */
$totalFacultyQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS total 
    FROM faculty_profiles
");
$totalFaculty = mysqli_fetch_assoc($totalFacultyQuery)['total'];

/* Present Today */
$presentQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS present 
    FROM faculty_attendance 
    WHERE attendance_date = '$today' AND status = 'Present'
");
$presentToday = mysqli_fetch_assoc($presentQuery)['present'];

/* Absent Today */
$absentQuery = mysqli_query($conn, "
    SELECT COUNT(*) AS absent 
    FROM faculty_attendance 
    WHERE attendance_date = '$today' AND status = 'Absent'
");
$absentToday = mysqli_fetch_assoc($absentQuery)['absent'];
?>

<!-- <div class="container mt-4">
    <h2>Attendance Dashboard</h2>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-center">
                <h4>Total Faculty</h4>
                <h2><?php echo $totalFaculty; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <h4>Present Today</h4>
                <h2><?php echo $presentToday; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <h4>Absent Today</h4>
                <h2><?php echo $absentToday; ?></h2>
            </div>
        </div>
    </div>
</div> -->
<div class="container mt-4">
    <h2>Attendance Dashboard</h2>

    <br>

    <!-- Quick Links Section -->
    <div class="row mt-4">
        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/admin/attendance/faculty_attendance_list.php" class="btn btn-primary w-100">
                📊 Faculty Attendance List
            </a>
        </div>
        <br>
        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/admin/attendance/faculty_list.php" class="btn btn-success w-100">
                👩‍🏫 Faculty List
            </a>
        </div>
        <br>
        <div class="col-md-4">
            <a href="<?= BASE_URL ?>/admin/attendance/monthly_report.php" class="btn btn-warning w-100">
                📆 Monthly Report
            </a>
        </div>
    </div>

    <br>

    <div class="row mt-3">
        <!-- Stats Cards -->
        <div class="col-md-4">
            <div class="card text-center">
                <h4>Total Faculty</h4>
                <h2><?php echo $totalFaculty; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <h4>Present Today</h4>
                <h2><?php echo $presentToday; ?></h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card text-center">
                <h4>Absent Today</h4>
                <h2><?php echo $absentToday; ?></h2>
            </div>
        </div>
    </div>

</div>

<style>
    
</style>


<?php require_once '../../layouts/footer.php'; ?>
