<?php
session_start();
include('../layouts/header.php');
include('../layouts/sidebar_student.php');
include('../config/connect.php'); // Adjust path as needed

// Get logged-in student id from session (users.id)
$user_id = $_SESSION['user_id'] ?? 1; // default 1 for testing

// Fetch student info from users + student_profiles
$student_query = mysqli_query($conn, "
    SELECT u.id as user_id, u.name, u.email, u.mobile, sp.course_id, sp.batch_id, sp.photo
    FROM users u
    LEFT JOIN student_profiles sp ON u.id = sp.user_id
    WHERE u.id='$user_id'
");
$student_profile = mysqli_fetch_assoc($student_query);

// Default values to avoid null warnings
$course_id = $student_profile['course_id'] ?? 0;
$batch_id = $student_profile['batch_id'] ?? 0;
$student_name = $student_profile['name'] ?? 'Student';

// 1️⃣ Subjects count
$subject_count_query = mysqli_query($conn, "SELECT COUNT(*) as total_subjects FROM subjects WHERE course_id='$course_id'");
$subject_count = mysqli_fetch_assoc($subject_count_query)['total_subjects'] ?? 0;

// 2️⃣ Assignments (study materials) count
$assignments_query = mysqli_query($conn, "SELECT COUNT(*) as total_assignments FROM study_materials WHERE batch_id='$batch_id'");
$total_assignments = mysqli_fetch_assoc($assignments_query)['total_assignments'] ?? 0;

// 3️⃣ Attendance %
$attendance_query = mysqli_query($conn, "
    SELECT COUNT(*) as total_classes,
           SUM(CASE WHEN status='Present' THEN 1 ELSE 0 END) as attended_classes
    FROM student_attendance
    WHERE student_id='$user_id'");
$attendance_data = mysqli_fetch_assoc($attendance_query);
$attendance_percentage = 0;
if ($attendance_data['total_classes'] > 0) {
    $attendance_percentage = round(($attendance_data['attended_classes'] / $attendance_data['total_classes']) * 100);
}

// 4️⃣ Fees status
$fees_paid_query = mysqli_query($conn, "
    SELECT SUM(paid_amount) as total_paid
    FROM fee_payments
    WHERE installment_id IN (SELECT id FROM fee_installments WHERE student_id='$user_id')");
$total_paid = mysqli_fetch_assoc($fees_paid_query)['total_paid'] ?? 0;

$total_fee_query = mysqli_query($conn, "SELECT total_amount FROM fee_structures WHERE course_id='$course_id'");
$total_fee = mysqli_fetch_assoc($total_fee_query)['total_amount'] ?? 0;

$fees_status = ($total_paid >= $total_fee && $total_fee > 0) ? 'Paid' : 'Pending';

// 5️⃣ Recent study materials
$materials_query = mysqli_query($conn, "
    SELECT s.*, u.name as faculty_name
    FROM study_materials s
    LEFT JOIN faculty_profiles f ON s.faculty_id=f.user_id
    LEFT JOIN users u ON f.user_id=u.id
    WHERE s.batch_id='$batch_id'
    ORDER BY s.uploaded_at DESC
    LIMIT 5
");

// 6️⃣ Latest fee payments
$fees_summary_query = mysqli_query($conn, "
    SELECT f.id as installment_id, f.amount, f.due_date, f.status, fp.paid_amount, fp.receipt_no
    FROM fee_installments f
    LEFT JOIN fee_payments fp ON f.id = fp.installment_id
    WHERE f.student_id='$user_id'
    ORDER BY f.due_date DESC
    LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Dashboard</title>

</head>
<body>

<div class="main">
    <!-- Header -->
    <div class="header">
        <h3>Welcome, <?php echo $student_name; ?> 👋</h3>
        
    </div>

    <!-- Cards -->
    <div class="cards">
        
        <div class="card">
            <a href="assignments.php">📝 Assignments</a>
            <p><?php echo $total_assignments; ?></p>
        </div>
        <div class="card">
            <a href="attendance.php">📊 Attendance</a>
            <p><?php echo $attendance_percentage; ?>%</p>
        </div>
        <div class="card">
            <a href="fees.php">💳 Fees Status</a>
            <p><?php echo $fees_status; ?></p>
        </div>
    </div>

    <!-- Recent Study Materials -->
    <div class="section">
        <h3>Recent Study Materials</h3>
        <table>
            <tr>
                <th>Title</th>
                <th>Faculty</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php while($material = mysqli_fetch_assoc($materials_query)) { ?>
            <tr>
                <td><?php echo $material['title']; ?></td>
                <td><?php echo $material['faculty_name'] ?? 'N/A'; ?></td>
                <td><?php echo date('d M Y', strtotime($material['uploaded_at'])); ?></td>
                <td><a href="../<?php echo $material['file_path']; ?>" target="_blank">View</a></td>
            </tr>
            <?php } ?>
        </table>
    </div>

    <!-- Fees Summary -->
    <div class="section">
        <h3>Fees Summary</h3>
        <table>
            <tr>
                <th>Installment ID</th>
                <th>Amount</th>
                <th>Due Date</th>
                <th>Paid Amount</th>
                <th>Receipt No</th>
                <th>Status</th>
            </tr>
            <?php while($fee = mysqli_fetch_assoc($fees_summary_query)) { ?>
            <tr>
                <td><?php echo $fee['installment_id']; ?></td>
                <td>₹<?php echo number_format($fee['amount']); ?></td>
                <td><?php echo date('d M Y', strtotime($fee['due_date'])); ?></td>
                <td>₹<?php echo number_format($fee['paid_amount'] ?? 0); ?></td>
                <td><?php echo $fee['receipt_no'] ?? '-'; ?></td>
                <td><?php echo $fee['status']; ?></td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

</body>
</html>
<?php include('../layouts/footer.php');  ?>