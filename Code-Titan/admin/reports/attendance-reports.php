<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* STUDENT ATTENDANCE REPORT */
$student_attendance = mysqli_query($conn, "
    SELECT u.name AS student,
           b.batch_name,
           sa.attendance_date,
           sa.status
    FROM student_attendance sa
    JOIN student_profiles sp ON sp.id = sa.student_id
    JOIN users u ON u.id = sp.user_id
    JOIN batches b ON b.id = sa.batch_id
    ORDER BY sa.attendance_date DESC
");

/* FACULTY ATTENDANCE REPORT */
$faculty_attendance = mysqli_query($conn, "
    SELECT u.name AS faculty,
           fa.attendance_date,
           fa.status
    FROM faculty_attendance fa
    JOIN faculty_profiles fp ON fp.id = fa.faculty_id
    JOIN users u ON u.id = fp.user_id
    ORDER BY fa.attendance_date DESC
");
?>

<div class="main-content" style="padding:20px;">
    <h1 class="mb-4">Attendance Reports</h1>

    <!-- ===== STUDENT ATTENDANCE REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Student Attendance Report
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Batch</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($student_attendance)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['student']); ?></td>
                            <td><?= $row['batch_name']; ?></td>
                            <td><?= date('d M Y', strtotime($row['attendance_date'])); ?></td>
                            <td>
                                <?= $row['status'] == 'present'
                                    ? '<span class="badge bg-success">Present</span>'
                                    : '<span class="badge bg-danger">Absent</span>'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== FACULTY ATTENDANCE REPORT ===== -->
    <div class="card">
        <div class="card-header bg-warning">
            Faculty Attendance Report
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Faculty</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($faculty_attendance)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['faculty']); ?></td>
                            <td><?= date('d M Y', strtotime($row['attendance_date'])); ?></td>
                            <td>
                                <?= $row['status'] == 'present'
                                    ? '<span class="badge bg-success">Present</span>'
                                    : '<span class="badge bg-danger">Absent</span>'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
