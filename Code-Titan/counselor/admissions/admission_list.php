<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

/* ---------- FETCH FILTER OPTIONS ---------- */
$courses = mysqli_query($conn, "SELECT id, course_name FROM courses WHERE status='active'");
$batches = mysqli_query($conn, "SELECT id, batch_name FROM batches WHERE status='active'");

/* ---------- FILTER VALUES ---------- */
$course_id = $_GET['course_id'] ?? '';
$batch_id  = $_GET['batch_id'] ?? '';
$status    = $_GET['status'] ?? '';

/* ---------- BASE QUERY ---------- */
$sql = "
SELECT 
    sp.id AS student_id,
    u.name,
    u.email,
    u.mobile,
    u.gender,
    c.course_name,
    b.batch_name,
    sp.admission_date,
    sp.admission_status,
    sp.city,
    sp.state
FROM student_profiles sp
JOIN users u ON u.id = sp.user_id
JOIN courses c ON c.id = sp.course_id
JOIN batches b ON b.id = sp.batch_id
WHERE 1
";

/* ---------- APPLY FILTERS ---------- */
if (!empty($course_id)) {
    $sql .= " AND sp.course_id = '$course_id'";
}
if (!empty($batch_id)) {
    $sql .= " AND sp.batch_id = '$batch_id'";
}
if (!empty($status)) {
    $sql .= " AND sp.admission_status = '$status'";
}

$sql .= " ORDER BY sp.id DESC";

$result = mysqli_query($conn, $sql);
?>

<link rel="stylesheet" type="text/css" href="../../../assets/css/style.css">

<div class="container-fluid">

<h2>Student Admission List</h2>

<!-- ===== FILTER FORM ===== -->
<form method="GET" class="filter-form">

    <select name="course_id">
        <option value="">All Courses</option>
        <?php while($c = mysqli_fetch_assoc($courses)) { ?>
            <option value="<?= $c['id'] ?>" <?= ($course_id==$c['id'])?'selected':'' ?>>
                <?= $c['course_name'] ?>
            </option>
        <?php } ?>
    </select>

    <select name="batch_id">
        <option value="">All Batches</option>
        <?php while($b = mysqli_fetch_assoc($batches)) { ?>
            <option value="<?= $b['id'] ?>" <?= ($batch_id==$b['id'])?'selected':'' ?>>
                <?= $b['batch_name'] ?>
            </option>
        <?php } ?>
    </select>

    <select name="status">
        <option value="">All Status</option>
        <option value="active" <?= ($status=='active')?'selected':'' ?>>Active</option>
        <option value="inactive" <?= ($status=='inactive')?'selected':'' ?>>Inactive</option>
    </select>

    <button type="submit">Filter</button>
    <a href="admission_list.php" class="reset-btn">Reset</a>
</form>

<!-- ===== DATA TABLE ===== -->
<table class="data-table">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Mobile</th>
    <th>Gender</th>
    <th>Course</th>
    <th>Batch</th>
    <th>Admission Date</th>
    <th>Status</th>
    <th>City</th>
    <th>State</th>
</tr>

<?php if(mysqli_num_rows($result)>0): ?>
<?php while($row=mysqli_fetch_assoc($result)): ?>
<tr>
    <td><?= $row['student_id'] ?></td>
    <td><?= $row['name'] ?></td>
    <td><?= $row['email'] ?></td>
    <td><?= $row['mobile'] ?></td>
    <td><?= ucfirst($row['gender']) ?></td>
    <td><?= $row['course_name'] ?></td>
    <td><?= $row['batch_name'] ?></td>
    <td><?= date('d M Y', strtotime($row['admission_date'])) ?></td>
    <td class="<?= $row['admission_status']=='active'?'status-active':'status-inactive' ?>">
        <?= ucfirst($row['admission_status']) ?>
    </td>
    <td><?= $row['city'] ?></td>
    <td><?= $row['state'] ?></td>
</tr>
<?php endwhile; ?>
<?php else: ?>
<tr>
    <td colspan="11" style="text-align:center;">No Records Found</td>
</tr>
<?php endif; ?>
</table>

</div>

<?php include('../../layouts/footer.php'); ?>
