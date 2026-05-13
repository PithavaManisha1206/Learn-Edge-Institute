    <?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');

$month = date('m');
$year  = date('Y');

if(isset($_POST['filter'])) {
    $month = $_POST['month'];
    $year  = $_POST['year'];
}

$query = mysqli_query($conn, "
    SELECT fp.employee_code, u.name,
    COUNT(fa.id) AS total_days,
    SUM(CASE WHEN fa.status='Present' THEN 1 ELSE 0 END) AS present_days
    FROM faculty_attendance fa
    JOIN faculty_profiles fp ON fp.id = fa.faculty_id
    JOIN users u ON u.id = fp.user_id
    WHERE MONTH(fa.attendance_date) = '$month'
    AND YEAR(fa.attendance_date) = '$year'
    GROUP BY fa.faculty_id
");
?>

<div class="container mt-4">
    <h2>Monthly Attendance Report</h2>

    <form method="post" class="form-inline mb-3">
        <input type="number" name="month" value="<?php echo $month; ?>" class="form-control">
        <input type="number" name="year" value="<?php echo $year; ?>" class="form-control">
        <button name="filter" class="btn btn-primary">Filter</button>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Employee Code</th>
                <th>Name</th>
                <th>Total Days</th>
                <th>Present Days</th>
            </tr>
        </thead>
        <tbody>
        <?php while($row = mysqli_fetch_assoc($query)) { ?>
            <tr>
                <td><?php echo $row['employee_code']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['total_days']; ?></td>
                <td><?php echo $row['present_days']; ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
</div>

<?php require_once '../../layouts/footer.php'; ?>
