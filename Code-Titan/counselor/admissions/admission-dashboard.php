<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

/* ---------- STATISTICS ---------- */
$totalAdmissions = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM student_profiles"))['total'];
$activeAdmissions = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM student_profiles WHERE admission_status='active'"))['total'];
$totalCourses = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM courses WHERE status='active'"))['total'];
$totalBatches = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM batches WHERE status='active'"))['total'];
$totalInquiries = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) total FROM inquiries"))['total'];

/* ---------- RECENT ADMISSIONS ---------- */
$recentSql = "
SELECT sp.id, u.name, u.mobile, c.course_name, b.batch_name,
       sp.admission_date, sp.admission_status
FROM student_profiles sp
JOIN users u ON u.id = sp.user_id
JOIN courses c ON c.id = sp.course_id
JOIN batches b ON b.id = sp.batch_id
ORDER BY sp.created_at DESC
LIMIT 5
";
$recentResult = mysqli_query($conn, $recentSql);
?>

<link rel="stylesheet" href="../../../assets/css/style.css">

<div class="dashboard-container">

<h2>Admission Dashboard</h2>

<!-- ===== QUICK LINKS ===== -->
<div class="quick-links">
    <a href="admission-form.php">➕ New Admission</a>
    <a href="admission_list.php">📋 Admission List</a>
    <a href="report_course_wise.php">📊 Course Report</a>
    <a href="report_gender_wise.php">📊 Gender Report</a>
    <a href="report_monthly_admission.php">📊 Monthly Report</a>
    <a href="report_inquiry_conversion.php">📊 Conversion Report</a>
</div>

<!-- ===== STAT CARDS ===== -->
<div class="stat-cards">
    <div class="stat-card">
        <h3>Total Admissions</h3>
        <p><?= $totalAdmissions ?></p>
    </div>
    <div class="stat-card">
        <h3>Active Admissions</h3>
        <p><?= $activeAdmissions ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Courses</h3>
        <p><?= $totalCourses ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Batches</h3>
        <p><?= $totalBatches ?></p>
    </div>
    <div class="stat-card">
        <h3>Total Inquiries</h3>
        <p><?= $totalInquiries ?></p>
    </div>
</div>

<!-- ===== RECENT ADMISSIONS ===== -->
<h3>Recent Admissions</h3>

<table class="data-table">
<tr>
    <th>ID</th>
    <th>Student Name</th>
    <th>Mobile</th>
    <th>Course</th>
    <th>Batch</th>
    <th>Date</th>
    <th>Status</th>
</tr>

<?php if(mysqli_num_rows($recentResult)>0){ 
while($row=mysqli_fetch_assoc($recentResult)){ ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['mobile'] ?></td>
    <td><?= $row['course_name'] ?></td>
    <td><?= $row['batch_name'] ?></td>
    <td><?= date('d M Y', strtotime($row['admission_date'])) ?></td>
    <td class="<?= $row['admission_status']=='active'?'status-active':'status-inactive' ?>">
        <?= ucfirst($row['admission_status']) ?>
    </td>
</tr>
<?php }} else { ?>
<tr>
    <td colspan="7" style="text-align:center;">No Recent Admissions</td>
</tr>
<?php } ?>
</table>

</div>

<?php include('../../layouts/footer.php'); ?>
