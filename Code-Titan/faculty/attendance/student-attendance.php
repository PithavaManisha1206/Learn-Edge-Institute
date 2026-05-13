<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_faculty.php');

$batch_id = $_GET['batch_id'] ?? '';
$date     = $_GET['date'] ?? date('Y-m-d');

if ($batch_id == '') {
    die("Batch ID is required");
}

/* ================= FETCH STUDENTS ================= */
$students = mysqli_query($conn, "
    SELECT 
        sp.id AS student_id,
        u.name AS student_name,
        sp.gender
    FROM student_profiles sp
    JOIN users u ON u.id = sp.user_id
    WHERE sp.batch_id = '$batch_id'
    AND sp.admission_status = 'Active'
    ORDER BY u.name
");

/* ================= SAVE ATTENDANCE ================= */
if (isset($_POST['save_attendance'])) {

    foreach ($_POST['attendance'] as $student_id => $status) {
        
    echo "abc c ";

        mysqli_query($conn, "
            INSERT INTO student_attendance
            (student_id, batch_id, attendance_date, status)
            VALUES ('$student_id', '$batch_id', '$date', '$status')
            ON DUPLICATE KEY UPDATE status = '$status'
        ");
    }

    echo "<script>alert('Attendance Saved Successfully');</script>";
}
?>

<div class="container mt-4">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Student Attendance</h5>
            <small>Date: <?= date('d-m-Y', strtotime($date)); ?></small>
        </div>

        <div class="card-body">
            <form method="post">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Student Name</th>
                            <th>Gender</th>
                            <th width="220">Attendance</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $i = 1;
                        while ($row = mysqli_fetch_assoc($students)) {

                            // Existing attendance
                            $att_q = mysqli_query($conn, "
                                SELECT status FROM student_attendance
                                WHERE student_id = '{$row['student_id']}'
                                AND attendance_date = '$date'
                            ");
                            $att = mysqli_fetch_assoc($att_q);
                            $current_status = $att['status'] ?? '';
                        ?>
                        <tr>
                            <td><?= $i++; ?></td>
                            <td class="text-start"><?= $row['student_name']; ?></td>
                            <td><?= $row['gender']; ?></td>
                            <td>
                                <label class="me-3">
                                    <input type="radio"
                                           name="attendance[<?= $row['student_id']; ?>]"
                                           value="Present"
                                           <?= ($current_status == 'Present') ? 'checked' : ''; ?>>
                                    Present
                                </label>
                                <label>
                                    <input type="radio"
                                           name="attendance[<?= $row['student_id']; ?>]"
                                           value="Absent"
                                           <?= ($current_status == 'Absent') ? 'checked' : ''; ?>>
                                    Absent
                                </label>
                            </td>
                        </tr>
                        <?php } ?>

                        <?php if (mysqli_num_rows($students) == 0) { ?>
                        <tr>
                            <td colspan="4" class="text-danger text-center">
                                No students found in this batch
                            </td>
                        </tr>
                        <?php } ?>

                    </tbody>
                </table>

                <div class="text-end">
                    <button type="submit"
                            name="save_attendance"
                            class="btn btn-success px-4">
                        Save Attendance
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
