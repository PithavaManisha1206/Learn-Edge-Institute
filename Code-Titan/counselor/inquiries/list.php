<?php
// session_start();

// // Admin access only
// if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
//     header('admin/');
//     exit;
// }

include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');
?>

<style>
/* ==========================
   General Styles
========================== */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f8;
}

.main-content {
    padding: 30px 20px;
}

/* ==========================
   Page Title
========================== */
.page-title {
    text-align: center;
    font-size: 28px;
    color: #101756ff;
    margin-bottom: 20px;
}

/* ==========================
   Card
========================== */
.card {
    background: #fff;
    padding: 20px 25px;
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    overflow-x: auto;
}

/* ==========================
   Header Section
========================== */
.card h3 {
    margin: 0;
    color: #333;
}

.card a.btn {
    text-decoration: none;
}

/* ==========================
   Table Styles
========================== */
.table {
    width: 100%;
    border-collapse: collapse;
}

.table thead {
    background: #4a5cff;
    color: #111010ff;
}

.table th, .table td {
    padding: 12px 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

.table tbody tr:nth-child(even) {
    background: #f9f9f9;
}

.table tbody tr:hover {
    background: #f1f1ff;
    transition: 0.3s;
}

/* ==========================
   Buttons
========================== */
.btn {
    padding: 6px 12px;
    border-radius: 8px;
    border: none;
    cursor: pointer;
    font-size: 13px;
    font-weight: 500;
    display: inline-block;
    transition: 0.3s;
}

/* Primary buttons */
.btn-primary {
    background: linear-gradient(135deg, #094956ff, #094956ff);
    color: #fff;
}
.btn-primary:hover {
    background: linear-gradient(135deg, #094956ff, #094956ff);
    transform: translateY(-2px);
}

/* Success buttons */
.btn-success {
    background: linear-gradient(135deg, #212e6dff, #0e1761ff);
    color: #fff;
}
.btn-success:hover {
    background: linear-gradient(135deg, #232267ff, #1f1668ff);
    transform: translateY(-2px);
}

/* Warning buttons */
.btn-warning {
    background: linear-gradient(135deg, #622502ff, #622502ff);
    color: #fff;
}
.btn-warning:hover {
    background: linear-gradient(135deg, #622502ff, #622502ff);
    transform: translateY(-2px);
}

/* Danger buttons */
.btn-danger {
    background: #dc3545;
    color: #fff;
}
.btn-danger:hover {
    background: #c82333;
    transform: translateY(-2px);
}

/* Secondary/back button */
.btn-secondary {
    background: #6c757d;
    color: #fff;
}
.btn-secondary:hover {
    background: #5a6268;
    transform: translateY(-2px);
}

/* ==========================
   Header Flex Layout
========================== */
.card > div:first-child {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
}

/* ==========================
   Responsive
========================== */
@media screen and (max-width: 768px) {
    .table th, .table td {
        padding: 10px 6px;
        font-size: 13px;
    }
    .card > div:first-child {
        flex-direction: column;
        align-items: flex-start;
    }
    .card > div:first-child a.btn {
        margin-top: 10px;
    }
}
</style>

<div class="main-content">

    <h1 class="page-title">Inquiries List</h1>

    <div class="card">
       
        <div>
            <h3>Student Inquiries</h3>
            <a href="new.php" class="btn btn-success">+ Add New Inquiry</a>
        </div>

        <table class="table">
            <thead>
                
                <tr>
                    <th>User id</th>
                    <th>Student Name</th>
                    <th>Mobile</th>
                    <th>Email</th>
                    <th>Course</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th>Assigned Counselor</th>
                    <th>Created At</th>
                    <th>Follow-up</th>
                    <th>Demo</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>

            <tbody>
<?php

$query = "
SELECT 
    inquiries.id,
    inquiries.student_name,
    inquiries.mobile,
    inquiries.email,
    inquiries.source,
    inquiries.created_at,

    courses.course_name,
    counselor_profiles.employee_code,
    inquiry_status.status_name

FROM inquiries

LEFT JOIN courses 
    ON inquiries.course_id = courses.id

LEFT JOIN counselor_profiles 
    ON inquiries.assigned_counselor = counselor_profiles.id

LEFT JOIN inquiry_status
    ON inquiries.status_id = inquiry_status.id

ORDER BY inquiries.created_at ASC
";

$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>
    <!-- USER ID (PRIMARY KEY) -->
    <td><?= $row['id']; ?></td>

    <td><?= htmlspecialchars($row['student_name']); ?></td>
    <td><?= htmlspecialchars($row['mobile']); ?></td>
    <td><?= htmlspecialchars($row['email']); ?></td>
    <td><?= htmlspecialchars($row['course_name']); ?></td>
    <td><?= htmlspecialchars($row['source']); ?></td>
    <td><?= htmlspecialchars($row['status_name'] ?? 'Unknown'); ?></td>
    <td><?= htmlspecialchars($row['employee_code'] ?? 'Not Assigned'); ?></td>
    <td><?= date('d-m-Y H:i', strtotime($row['created_at'])); ?></td>
    <td><a href="followup.php?id=<?= $row['id']; ?>" class="btn btn-primary btn-sm">Followup</a></td>
    <td><a href="demo.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Demo</a></td>
    <td><a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a></td>
    <td>
        <a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure you want to delete this inquiry?');">
            Delete
        </a>
    </td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='12'>No Inquiries Found</td></tr>";
}
?>
</tbody>
        </table>

        <div style="display:flex; justify-content: flex-end; align-items:center; margin-top:15px;">
            <a href="../dashboard.php" class="btn btn-secondary">← Back </a>
        </div>

    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
