<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* ALL INQUIRIES */
$inquiries = mysqli_query($conn, "
    SELECT i.id, i.student_name, i.mobile, i.email, c.course_name,
           i.source, i.created_at, u.name AS counselor
    FROM inquiries i
    LEFT JOIN courses c ON c.id = i.course_id
    LEFT JOIN users u ON u.id = i.assigned_counselor
    ORDER BY i.created_at DESC
");

/* FOLLOW-UP SUMMARY */
$followups = mysqli_query($conn, "
    SELECT i.student_name, u.name AS counselor,
           f.followup_date, f.next_followup_date, f.notes
    FROM inquiry_followups f
    JOIN inquiries i ON i.id = f.inquiry_id
    JOIN users u ON u.id = f.counselor_id
    ORDER BY f.followup_date DESC
");

/* ADMISSION (CONVERTED STUDENTS) */
$admissions = mysqli_query($conn, "
    SELECT u.name, u.mobile, c.course_name,
           sp.admission_date, sp.admission_status
    FROM student_profiles sp
    JOIN users u ON u.id = sp.user_id
    JOIN courses c ON c.id = sp.course_id
    ORDER BY sp.admission_date DESC
");
?>

<div class="main-content" style="padding:20px;">
    <h1 class="mb-4">Inquiry & Admission Reports</h1>

    <!-- ===== INQUIRY REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Inquiry Report
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Source</th>
                        <th>Counselor</th>
                        <th>Inquiry Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($inquiries)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['student_name']); ?></td>
                            <td><?= $row['mobile']; ?></td>
                            <td><?= $row['email']; ?></td>
                            <td><?= $row['course_name']; ?></td>
                            <td><?= ucfirst($row['source']); ?></td>
                            <td><?= $row['counselor'] ?? 'Unassigned'; ?></td>
                            <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== FOLLOW-UP REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            Inquiry Follow-up Report
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Student</th>
                        <th>Counselor</th>
                        <th>Follow-up Date</th>
                        <th>Next Follow-up</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($followups)) { ?>
                        <tr>
                            <td><?= $row['student_name']; ?></td>
                            <td><?= $row['counselor']; ?></td>
                            <td><?= date('d M Y', strtotime($row['followup_date'])); ?></td>
                            <td><?= date('d M Y', strtotime($row['next_followup_date'])); ?></td>
                            <td><?= $row['notes']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== ADMISSION REPORT ===== -->
    <div class="card">
        <div class="card-header bg-success text-white">
            Admission Report
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Student Name</th>
                        <th>Mobile</th>
                        <th>Course</th>
                        <th>Admission Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($admissions)) { ?>
                        <tr>
                            <td><?= $row['name']; ?></td>
                            <td><?= $row['mobile']; ?></td>
                            <td><?= $row['course_name']; ?></td>
                            <td><?= date('d M Y', strtotime($row['admission_date'])); ?></td>
                            <td>
                                <?= $row['admission_status'] == 1
                                    ? '<span class="badge bg-success">Admitted</span>'
                                    : '<span class="badge bg-danger">Cancelled</span>'; ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
