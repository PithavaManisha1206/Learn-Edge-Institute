<?php
session_start();
include('../layouts/header.php');
include('../layouts/sidebar_student.php');
include('../config/connect.php'); // Adjust path as needed

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$student_id = $_SESSION['user_id'];

// Fetch student name
$stmt_name = $conn->prepare("SELECT name FROM users WHERE id = ?");
$stmt_name->bind_param("i", $student_id);
$stmt_name->execute();
$result_name = $stmt_name->get_result();
$student = $result_name->fetch_assoc();
$student_name = $student['name'] ?? "Student";

// Fetch attendance with batch name
$stmt = $conn->prepare("
    SELECT sa.attendance_date, sa.status, b.batch_name AS batch_name
    FROM student_attendance sa
    LEFT JOIN batches b ON sa.batch_id = b.id
    WHERE sa.student_id = ?
    ORDER BY sa.attendance_date DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

$attendance_records = [];
while ($row = $result->fetch_assoc()) {
    $attendance_records[] = $row;
}

// Calculate summary statistics
$total_classes = count($attendance_records);
$present_count = 0;
$absent_count = 0;

foreach ($attendance_records as $record) {
    $status_lower = strtolower($record['status']);
    if ($status_lower === 'present') $present_count++;
    elseif ($status_lower === 'absent') $absent_count++;
}

$attendance_percent = $total_classes > 0 ? round(($present_count / $total_classes) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Attendance Report</title>
    
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h2>📅 Attendance Report</h2>
        </div>

        <!-- Attendance Table -->
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Batch</th>
                    <th>Student</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($attendance_records) === 0): ?>
                    <tr><td colspan="4">No attendance records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($attendance_records as $record): 
                        $date = date('d M Y', strtotime($record['attendance_date']));
                        $status = strtolower($record['status']);
                        $status_class = in_array($status, ['present','absent','leave']) ? $status : '';
                        $batch = htmlspecialchars($record['batch_name'] ?? "N/A");

                    ?>
                    <tr>
                        <td><?= $date ?></td>
                        <td><?= $batch ?></td>
                        <td><?= htmlspecialchars($student_name) ?></td>
                        <td class="<?= $status_class ?>"><?= ucfirst($status) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
<?php include('../layouts/footer.php');  ?>