<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* FACULTY PROFILE REPORT */
$faculty = mysqli_query($conn, "
    SELECT u.name, u.email, u.mobile,
           fp.employee_code, fp.qualification, fp.experience_years, fp.specialization
    FROM faculty_profiles fp
    JOIN users u ON u.id = fp.user_id
    ORDER BY u.name
");

/* FACULTY ATTENDANCE SUMMARY */
$attendance = mysqli_query($conn, "
    SELECT u.name,
           SUM(CASE WHEN fa.status = 'present' THEN 1 ELSE 0 END) AS present_days,
           SUM(CASE WHEN fa.status = 'absent' THEN 1 ELSE 0 END) AS absent_days
    FROM faculty_attendance fa
    JOIN faculty_profiles fp ON fp.id = fa.faculty_id
    JOIN users u ON u.id = fp.user_id
    GROUP BY u.name
");

/* FACULTY DEMO CLASS REPORT */
$demos = mysqli_query($conn, "
    SELECT u.name AS faculty, COUNT(dc.id) AS total_demos
    FROM demo_classes dc
    JOIN faculty_profiles fp ON fp.id = dc.faculty_id
    JOIN users u ON u.id = fp.user_id
    GROUP BY u.name
");
?>

<div class="main-content" style="padding:20px;">
    <h1 class="mb-4">Faculty Reports</h1>

    <!-- ===== FACULTY PROFILE REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Faculty Profile Report
        </div>
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Employee Code</th>
                        <th>Qualification</th>
                        <th>Experience (Years)</th>
                        <th>Specialization</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($faculty)) { ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= $row['email']; ?></td>
                            <td><?= $row['mobile']; ?></td>
                            <td><?= $row['employee_code']; ?></td>
                            <td><?= $row['qualification']; ?></td>
                            <td><?= $row['experience_years']; ?></td>
                            <td><?= $row['specialization']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== FACULTY ATTENDANCE REPORT ===== -->
    <div class="card mb-4">
        <div class="card-header bg-warning">
            Faculty Attendance Summary
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Faculty Name</th>
                        <th>Present Days</th>
                        <th>Absent Days</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($attendance)) { ?>
                        <tr>
                            <td><?= $row['name']; ?></td>
                            <td>
                                <span class="badge bg-success"><?= $row['present_days']; ?></span>
                            </td>
                            <td>
                                <span class="badge bg-danger"><?= $row['absent_days']; ?></span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ===== FACULTY DEMO REPORT ===== -->
    <div class="card">
        <div class="card-header bg-success text-white">
            Faculty Demo Class Report
        </div>
        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Faculty Name</th>
                        <th>Total Demo Classes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($demos)) { ?>
                        <tr>
                            <td><?= $row['faculty']; ?></td>
                            <td><?= $row['total_demos']; ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?php require_once '../../layouts/footer.php'; ?>
