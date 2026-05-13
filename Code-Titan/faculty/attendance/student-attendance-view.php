<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_faculty.php');
$date     = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

 

/* ================= STUDENTS + ATTENDANCE ================= */
$students = mysqli_query($conn, "
    SELECT 
        u.name AS student_name,
        sa.status AS attendance_status
    FROM student_profiles sp
    JOIN users u 
        ON u.id = sp.user_id
    JOIN student_attendance sa
        ON sa.student_id = sp.id
        AND sa.attendance_date = '$date'
        AND sa.status IN ('Present', 'Absent')
    WHERE sp.admission_status = 'Active'
    ORDER BY u.name
");
?>


<div class="container mt-4">

    <!-- DATE FILTER -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="get" class="row g-3 align-items-end">
                <input type="hidden" name="batch_id" value="<?= $batch_id; ?>">

                <div class="col-md-4">
                    <label class="form-label fw-semibold">Select Date</label>
                    <input type="date" name="date" value="<?= $date; ?>" class="form-control">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Submit
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- STUDENT ATTENDANCE TABLE -->
    <div class="card">
        <div class="card-body">

            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th style="width:80px">#</th>
                        <th>Student Name</th>
                        <th style="width:200px">Status</th>
                    </tr>
                </thead>
                <tbody>

                <?php
                $i = 1;
                if (mysqli_num_rows($students) > 0) {
                    while ($row = mysqli_fetch_assoc($students)) {
                ?>
                    <tr>
                        <td class="text-center"><?= $i++; ?></td>
                        <td><?= $row['student_name']; ?></td>
                        <td class="text-center">
                            <?php if ($row['attendance_status'] == 'Present') { ?>
                                <span class="badge-present">Present</span>
                            <?php } else { ?>
                                <span class="badge-absent">Absent</span>
                            <?php } ?>
                        </td>
                    </tr>
                <?php } } else { ?>
                    <tr>
                        <td colspan="3" class="text-center no-data">
                            No attendance found for this date
                        </td>
                    </tr>
                <?php } ?>

                </tbody>
            </table>

        </div>
    </div>

</div>
