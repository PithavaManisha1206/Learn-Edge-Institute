<?php
session_start();
if (!isset($_SESSION['faculty_id'])) {
    header("Location: faculty_login.php");
    exit();
}
include('../layouts/header.php');
include('../config/connect.php');
include('../layouts/sidebar_faculty.php');


$faculty_id = $_SESSION['faculty_id'];

// Fetch faculty basic info
$query = "SELECT 
            u.name, u.email, u.mobile,
            f.employee_code, f.joining_date,
            f.qualification, f.experience_years, f.specialization
          FROM users u
          JOIN faculty_profiles f ON u.id = f.user_id
          WHERE u.id = '$faculty_id'";
$result = mysqli_query($conn, $query);
$faculty = mysqli_fetch_assoc($result);

// Count courses assigned
$courses_count = 0;
$courses_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM demo_classes WHERE faculty_id = '$faculty_id'");
if ($courses_query && mysqli_num_rows($courses_query) > 0) {
    $courses_data = mysqli_fetch_assoc($courses_query);
    $courses_count = $courses_data['total'];
}

// Attendance Summary
$attendance_summary = ['Present'=>0, 'Absent'=>0];
$attendance_query = mysqli_query($conn, "
    SELECT status, COUNT(*) as total 
    FROM faculty_attendance 
    WHERE faculty_id = '$faculty_id' 
    GROUP BY status
");
if($attendance_query && mysqli_num_rows($attendance_query) > 0){
    while($row = mysqli_fetch_assoc($attendance_query)){
        $status = strtolower(trim($row['status']));
        if ($status == 'present') $attendance_summary['Present'] = $row['total'];
        if ($status == 'absent')  $attendance_summary['Absent'] = $row['total'];
    }
}

// Recent demo classes
$demo_classes = [];
$demo_query = mysqli_query($conn, "
    SELECT d.*, b.batch_name, i.student_name
    FROM demo_classes d
    LEFT JOIN batches b ON d.batch_id = b.id
    LEFT JOIN inquiries i ON d.inquiry_id = i.id
    WHERE d.faculty_id = '$faculty_id'
    ORDER BY d.demo_date DESC
    LIMIT 5
");
if($demo_query && mysqli_num_rows($demo_query) > 0){
    while($row = mysqli_fetch_assoc($demo_query)){
        $demo_classes[] = $row;
    }
}

// Count materials uploaded by faculty
$materials_count = 0;
$materials_query = mysqli_query($conn, "SELECT COUNT(*) as total FROM study_materials WHERE faculty_id = '$faculty_id'");
if($materials_query && mysqli_num_rows($materials_query) > 0){
    $materials_data = mysqli_fetch_assoc($materials_query);
    $materials_count = $materials_data['total'];
}
?>


<div class="dashboard-container">

    <div class="dashboard-header">
        <div>
            <h2>Faculty Dashboard</h2>
            <p>Welcome, <b><?php echo htmlspecialchars($faculty['name']); ?></b></p>
        </div>
        <div>
            <a href="../faculty/faculty_login.php" class="btn btn-logout">Logout</a>
        </div>
    </div>

    <!-- Quick Cards -->
    <div class="cards-container">
        <!-- Attendance Card -->
        <div class="card">
            <h3>Attendance Summary</h3>
            <p>Present: <?php echo $attendance_summary['Present']; ?></p>
            <p>Absent: <?php echo $attendance_summary['Absent']; ?></p>
        </div>

        <!-- Materials Card -->
        <div class="card">
            <h3>Study Materials</h3>
            <a href="materials/list.php">View Materials (<?php echo $materials_count; ?>)</a>
            <a href="materials/upload.php">Upload New Material</a>
        </div>

        <!-- Profile Card -->
        <div class="card">
            <h3>Profile</h3>
            <a href="profile/view.php">View Profile</a>
            <a href="profile/update.php">Update Profile</a>
        </div>
    </div>

    <!-- Recent Demo Classes Table -->
    <div class="quick-info">
        <h3>Recent Demo Classes</h3>
        <?php if(!empty($demo_classes)): ?>
            <table class="demo-table">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Batch</th>
                        <th>Demo Date</th>
                        <th>Attendance</th>
                        <th>Feedback</th>
                        <th>Conversion</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($demo_classes as $demo): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($demo['student_name']); ?></td>
                        <td><?php echo htmlspecialchars($demo['batch_name']); ?></td>
                        <td><?php echo date('d M Y', strtotime($demo['demo_date'])); ?></td>
                        <td><?php echo htmlspecialchars($demo['attendance']); ?></td>
                        <td><?php echo htmlspecialchars($demo['feedback']); ?></td>
                        <td><?php echo htmlspecialchars($demo['conversion_status']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No demo classes assigned yet.</p>
        <?php endif; ?>
    </div>

</div>

<?php include('../layouts/footer.php'); ?>
