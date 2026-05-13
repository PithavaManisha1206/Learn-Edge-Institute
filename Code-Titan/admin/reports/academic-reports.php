<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* COURSES */
$courses = mysqli_query($conn, "
    SELECT c.id, c.course_name, c.status,
           COUNT(DISTINCT b.id) AS total_batches,
           COUNT(DISTINCT s.id) AS total_subjects
    FROM courses c
    LEFT JOIN batches b ON b.course_id = c.id
    LEFT JOIN subjects s ON s.course_id = c.id
    GROUP BY c.id
    ORDER BY c.course_name
");

/* BATCHES */
$batches = mysqli_query($conn, "
    SELECT b.batch_name, c.course_name, b.capacity, b.status
    FROM batches b
    JOIN courses c ON c.id = b.course_id
    ORDER BY c.course_name
");

/* SUBJECTS */
$subjects = mysqli_query($conn, "
    SELECT s.subject_name, c.course_name, s.status
    FROM subjects s
    JOIN courses c ON c.id = s.course_id
    ORDER BY c.course_name
");
?>

<div class="main-content" style="padding:20px;">
  <center>  <h1 class="mb-4">Academic Reports</h1></center>

    <!-- ===== COURSE REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Course Summary Report
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Course Name</th>
                        <th>Total Batches</th>
                        <th>Total Subjects</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($courses)) { ?>
                        <tr>
                            <td><?= $row['course_name']; ?></td>
                            <td><?= $row['total_batches']; ?></td>
                            <td><?= $row['total_subjects']; ?></td>
                            <td>
                                <?= $row['status'] == 1 
                                    ? '<span class="badge bg-success">Active</span>' 
                                    : '<span class="badge bg-danger">Inactive</span>'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== BATCH REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            Batch Report
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Batch Name</th>
                        <th>Course</th>
                        <th>Capacity</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($batches)) { ?>
                        <tr>
                            <td><?= $row['batch_name']; ?></td>
                            <td><?= $row['course_name']; ?></td>
                            <td><?= $row['capacity']; ?></td>
                            <td>
                                <?= $row['status'] == 1 
                                    ? '<span class="badge bg-success">Active</span>' 
                                    : '<span class="badge bg-danger">Inactive</span>'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== SUBJECT REPORT ===== -->
    <div class="card">
        <div class="card-header bg-warning">
            Subject Report
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Subject Name</th>
                        <th>Course</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($subjects)) { ?>
                        <tr>
                            <td><?= $row['subject_name']; ?></td>
                            <td><?= $row['course_name']; ?></td>
                            <td>
                                <?= $row['status'] == 1 
                                    ? '<span class="badge bg-success">Active</span>' 
                                    : '<span class="badge bg-danger">Inactive</span>'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
