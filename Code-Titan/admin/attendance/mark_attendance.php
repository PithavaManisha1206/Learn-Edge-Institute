<?php
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');

$user_id = $_GET['user_id'];
$today = date('Y-m-d');

/* Get faculty id */
$facultyQuery = mysqli_query($conn, "
    SELECT id FROM faculty_profiles WHERE user_id = '$user_id'
");
$faculty = mysqli_fetch_assoc($facultyQuery);
$faculty_id = $faculty['id'];

if(isset($_POST['submit'])) {
    $status = $_POST['status'];

    mysqli_query($conn, "
        INSERT INTO faculty_attendance (faculty_id, attendance_date, status)
        VALUES ('$faculty_id', '$today', '$status')
        ON DUPLICATE KEY UPDATE status = '$status'
    ");

    echo "<script>alert('Attendance marked successfully');window.location='faculty_attendance_list.php';</script>";
}
?>

<div class="container mt-4">
    <h2>Mark Attendance</h2>

    <form method="post">
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="">Select</option>
                <option value="Present">Present</option>
                <option value="Absent">Absent</option>
            </select>
        </div>
        <br>
        <button type="submit" name="submit" class="btn btn-success">
            Save Attendance
        </button>
    </form>
</div>

<?php require_once '../../layouts/footer.php'; ?>
