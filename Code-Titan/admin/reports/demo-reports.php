<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* DEMO CLASS REPORT */
$demos = mysqli_query($conn, "
    SELECT i.student_name,
           c.course_name,
           b.batch_name,
           u.name AS faculty,
           dc.demo_date,
           dc.attendance,
           dc.feedback,
           dc.conversion_status
    FROM demo_classes dc
    JOIN inquiries i ON i.id = dc.inquiry_id
    JOIN batches b ON b.id = dc.batch_id
    JOIN courses c ON c.id = b.course_id
    JOIN faculty_profiles fp ON fp.id = dc.faculty_id
    JOIN users u ON u.id = fp.user_id
    ORDER BY dc.demo_date DESC
");
?>

<div class="main-content" style="padding:20px;">
    <h1 class="mb-4">Demo Class Reports</h1>

    <!-- ===== DEMO CLASS REPORT ===== -->
    <div class="card">
        <div class="card-header bg-primary text-white">
            Demo Class Report
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Faculty</th>
                        <th>Demo Date</th>
                        <th>Attendance</th>
                        <th>Feedback</th>
                        <th>Conversion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($demos)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['student_name']); ?></td>
                            <td><?= $row['course_name']; ?></td>
                            <td><?= $row['batch_name']; ?></td>
                            <td><?= $row['faculty']; ?></td>
                            <td><?= date('d M Y', strtotime($row['demo_date'])); ?></td>
                            <td>
                                <?= $row['attendance'] == 'present'
                                    ? '<span class="badge bg-success">Present</span>'
                                    : '<span class="badge bg-danger">Absent</span>'; ?>
                            </td>
                            <td><?= $row['feedback'] ?: '-'; ?></td>
                            <td>
                                <?= $row['conversion_status'] == 1
                                    ? '<span class="badge bg-success">Converted</span>'
                                    : '<span class="badge bg-warning text-dark">Not Converted</span>'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
