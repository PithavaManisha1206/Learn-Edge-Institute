<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
?>

<div class="faculty-profile">
  <h2> Faculty Attendance List</h2>

  <?php

$today = date('Y-m-d');

$query = mysqli_query($conn, "
    SELECT u.id AS user_id, u.name, fp.employee_code,
    fa.status AS attendance_status
    FROM faculty_profiles fp
    JOIN users u ON u.id = fp.user_id
    LEFT JOIN faculty_attendance fa 
        ON fa.faculty_id = fp.id 
        AND fa.attendance_date = '$today'
");
?>

<div class="container mt-4">
    <h2>Faculty Attendance List (<?php echo $today; ?>)</h2>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Employee Code</th>
                <th>Faculty Name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?php echo $row['employee_code']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td>
                    <?php echo $row['attendance_status'] ?? 'Not Marked'; ?>
                </td>
                <td>
                    <a href="mark_attendance.php?user_id=<?php echo $row['user_id']; ?>" 
                       class="btn btn-primary btn-sm">
                        Mark Attendance
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

</div>


<?php require_once '../../layouts/footer.php'; ?>
