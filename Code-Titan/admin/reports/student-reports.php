<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* STUDENT LIST */
$students = mysqli_query($conn, "
    SELECT u.name, u.mobile, u.email,
           c.course_name, b.batch_name,
           sp.admission_date, sp.admission_status
    FROM student_profiles sp
    JOIN users u ON u.id = sp.user_id
    JOIN courses c ON c.id = sp.course_id
    LEFT JOIN batches b ON b.id = sp.batch_id
    ORDER BY sp.admission_date DESC
");

/* STUDENT DOCUMENT COUNT */
$documents = mysqli_query($conn, "
    SELECT u.name, COUNT(sd.id) AS doc_count
    FROM student_documents sd
    JOIN student_profiles sp ON sp.id = sd.student_id
    JOIN users u ON u.id = sp.user_id
    GROUP BY u.name
");
$docData = [];
while ($row = mysqli_fetch_assoc($documents)) {
    $docData[$row['name']] = $row['doc_count'];
}
?>

<div class="main-content" style="padding:20px;">
    <h1 class="mb-4">Student Reports</h1>

    <!-- ===== STUDENT LIST REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Student List Report
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Student Name</th>
                        <th>Mobile</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Batch</th>
                        <th>Admission Date</th>
                        <th>Status</th>
                        <th>Documents</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($students)) { 
                        $docCount = $docData[$row['name']] ?? 0;
                    ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= $row['mobile']; ?></td>
                            <td><?= $row['email']; ?></td>
                            <td><?= $row['course_name']; ?></td>
                            <td><?= $row['batch_name'] ?? 'Not Assigned'; ?></td>
                            <td><?= date('d M Y', strtotime($row['admission_date'])); ?></td>
                            <td>
                                <?= $row['admission_status'] == 1
                                    ? '<span class="badge bg-success">Admitted</span>'
                                    : '<span class="badge bg-danger">Inactive</span>'; ?>
                            </td>
                            <td>
                                <span class="badge bg-info">
                                    <?= $docCount; ?> Docs
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
