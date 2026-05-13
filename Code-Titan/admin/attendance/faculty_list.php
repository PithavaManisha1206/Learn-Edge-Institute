<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');

/* Fetch all faculty */
$query = mysqli_query($conn, "
    SELECT 
        fp.id AS faculty_id,
        fp.employee_code,
        u.name,
        u.email,
        u.mobile
    FROM faculty_profiles fp
    JOIN users u ON u.id = fp.user_id
    ORDER BY u.name ASC
");
?>

<div class="container mt-4">
    <h2>Faculty List</h2>

    <table class="table table-bordered table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Employee Code</th>
                <th>Faculty Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Attendance</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $i = 1;
        while($row = mysqli_fetch_assoc($query)) { 
        ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo $row['employee_code']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['email']; ?></td>
                <td><?php echo $row['mobile']; ?></td>
                <td>
                    <a href="attendance_detail.php?faculty_id=<?php echo $row['faculty_id']; ?>"
                       class="btn btn-primary btn-sm">
                        View Attendance
                    </a>
                </td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php require_once '../../layouts/footer.php'; ?>
