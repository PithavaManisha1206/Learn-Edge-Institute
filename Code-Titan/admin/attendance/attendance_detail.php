<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');


$faculty_id = $_GET['faculty_id'];

$query = mysqli_query($conn, "
    SELECT attendance_date, status
    FROM faculty_attendance
    WHERE faculty_id = '$faculty_id'
    ORDER BY attendance_date DESC
");
?>

<div class="container mt-4">
    <h2>Attendance Details</h2>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?php echo $row['attendance_date']; ?></td>
                <td><?php echo $row['status']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php require_once '../../layouts/footer.php'; ?>
