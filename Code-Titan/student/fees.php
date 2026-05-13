<?php
session_start();
include('../config/connect.php'); // DB connection
include('../layouts/header.php'); // Header
include('../layouts/sidebar_student.php'); // Sidebar

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch student profile along with course and batch names
$stmt = $conn->prepare("
    SELECT sp.*, c.course_name, b.batch_name, u.name AS student_name, u.email AS student_email
    FROM student_profiles sp
    LEFT JOIN courses c ON sp.course_id = c.id
    LEFT JOIN batches b ON sp.batch_id = b.id
    LEFT JOIN users u ON sp.user_id = u.id
    WHERE sp.user_id = ?
    LIMIT 1
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();

// Student info fallbacks
$student_name = $profile['student_name'] ?? "Student Name";
$course_name = $profile['course_name'] ?? "Course Name";
$batch_name = $profile['batch_name'] ?? "Batch Name";
$photo = $profile['photo'] ?? "https://via.placeholder.com/150";
$gender = $profile['gender'] ?? "Not specified";
$date_of_birth = isset($profile['date_of_birth']) ? date('d M Y', strtotime($profile['date_of_birth'])) : "N/A";
$admission_date = isset($profile['admission_date']) ? date('d M Y', strtotime($profile['admission_date'])) : "N/A";
$address = $profile['address'] ?? "";
$city = $profile['city'] ?? "";
$state = $profile['state'] ?? "";
$pincode = $profile['pincode'] ?? "";
$parent_name = $profile['parent_name'] ?? "";
$parent_relation = $profile['parent_relation'] ?? "";
$parent_mobile = $profile['parent_mobile'] ?? "";
$parent_email = $profile['parent_email'] ?? "";
$parent_occupation = $profile['parent_occupation'] ?? "";
$emergency_contact = $profile['emergency_contact'] ?? "";
$remarks = $profile['remarks'] ?? "";
$student_email = $profile['student_email'] ?? "N/A";

// Fetch fees info
$sqlFees = "
SELECT 
    fs.total_amount AS course_total_fee,
    IFNULL(SUM(fi.amount), 0) AS total_installments,
    IFNULL(SUM(fp.paid_amount), 0) AS total_paid,
    (IFNULL(SUM(fi.amount), 0) - IFNULL(SUM(fp.paid_amount), 0)) AS due_amount
FROM student_profiles sp
LEFT JOIN fee_structures fs ON fs.course_id = sp.course_id
LEFT JOIN fee_installments fi ON fi.student_id = sp.user_id
LEFT JOIN fee_payments fp ON fp.installment_id = fi.id
WHERE sp.user_id = ?
";
$stmtFees = $conn->prepare($sqlFees);
$stmtFees->bind_param("i", $user_id);
$stmtFees->execute();
$resultFees = $stmtFees->get_result();
$fees = $resultFees->fetch_assoc();

// Fee fallbacks
$total_course_fee = $fees['course_total_fee'] ?? 0;
$total_installments = $fees['total_installments'] ?? 0;
$total_paid = $fees['total_paid'] ?? 0;
$due_amount = $fees['due_amount'] ?? 0;

?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Profile</title>
</head>
<body>

<div class="profile-card">
    <!-- Profile Header -->
    <div class="profile-header">
        <div>
            <h2><?= htmlspecialchars($student_name) ?></h2>
            <p><?= htmlspecialchars($course_name) ?> | <?= htmlspecialchars($batch_name) ?></p>
        </div>
    </div>
    
    <!-- Profile Content -->
    <div class="profile-content">
        <!-- Fees Info -->
        <div class="section-title">Fees Details</div>
        <div class="info-grid">
            <div class="info-box"><strong>Course Total Fee</strong><?= number_format($total_course_fee, 2) ?></div>
            <div class="info-box"><strong>Total Installments</strong><?= number_format($total_installments, 2) ?></div>
            <div class="info-box"><strong>Total Paid</strong><?= number_format($total_paid, 2) ?></div>
            <div class="info-box"><strong>Due Amount</strong><?= number_format($due_amount, 2) ?></div>
        </div>

        <!-- Personal Info -->
        <div class="section-title">Personal Information</div>
        <div class="info-grid">
            <div class="info-box"><strong>Email</strong><?= htmlspecialchars($student_email) ?></div>
            <div class="info-box"><strong>Phone</strong><?= htmlspecialchars($parent_mobile ?: $emergency_contact ?: "N/A") ?></div>
            <div class="info-box"><strong>Date of Birth</strong><?= $date_of_birth ?></div>
            <div class="info-box"><strong>Gender</strong><?= htmlspecialchars($gender) ?></div>
            <div class="info-box"><strong>Address</strong><?= htmlspecialchars("$address, $city, $state - $pincode") ?></div>
            <div class="info-box"><strong>Emergency Contact</strong><?= htmlspecialchars($emergency_contact) ?></div>
        </div>

        <!-- Academic Info -->
        <div class="section-title">Academic Details</div>
        <div class="info-grid">
            <div class="info-box"><strong>Admission Date</strong><?= $admission_date ?></div>
            <div class="info-box"><strong>Course</strong><?= htmlspecialchars($course_name) ?></div>
            <div class="info-box"><strong>Batch</strong><?= htmlspecialchars($batch_name) ?></div>
            <div class="info-box"><strong>Admission Status</strong><?= htmlspecialchars($profile['admission_status'] ?? "N/A") ?></div>
        </div>

        <!-- Parent / Guardian Info -->
        <div class="section-title">Parent / Guardian Details</div>
        <div class="info-grid">
            <div class="info-box"><strong>Name</strong><?= htmlspecialchars($parent_name) ?></div>
            <div class="info-box"><strong>Relation</strong><?= htmlspecialchars($parent_relation) ?></div>
            <div class="info-box"><strong>Mobile</strong><?= htmlspecialchars($parent_mobile) ?></div>
            <div class="info-box"><strong>Email</strong><?= htmlspecialchars($parent_email) ?></div>
            <div class="info-box"><strong>Occupation</strong><?= htmlspecialchars($parent_occupation) ?></div>
        </div>


        <!-- Remarks -->
        <?php if(!empty($remarks)): ?>
        <div class="section-title">Remarks</div>
        <div class="info-box"><?= htmlspecialchars($remarks) ?></div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
<?php include('../layouts/footer.php');  ?>