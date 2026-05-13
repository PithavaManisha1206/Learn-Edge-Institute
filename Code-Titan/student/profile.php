<?php
session_start();
include('../config/connect.php'); // Adjust path as needed
include('../layouts/header.php');
include('../layouts/sidebar_student.php');

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch student profile along with course name and batch name
$stmt = $conn->prepare("
    SELECT sp.*, c.course_name AS course_name, b.batch_name AS batch_name, u.name AS student_name, u.email AS student_email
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

// Fallbacks if data is missing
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

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Profile</title>
   
</head>
<body>

<!-- Profile Card -->
<div class="profile-card" style="background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.1); margin: 20px 0;">

    <!-- Profile Header -->
    <div class="profile-header" style="background: #1976d2; color: #fff; padding: 30px 40px; display: flex; align-items: center; gap: 30px; flex-wrap: wrap;">
        <div>
            <h2 style="font-size: 26px; margin-bottom: 5px;"><?= htmlspecialchars($student_name) ?></h2>
            <p style="font-size: 16px; opacity: 0.9;"><?= htmlspecialchars($course_name) ?> | <?= htmlspecialchars($batch_name) ?></p>
        </div>
    </div>

    <!-- Profile Content -->
    <div class="profile-content" style="padding: 30px 40px;">

        <div class="section-title" style="font-size: 20px; color: #1976d2; margin-bottom: 15px; border-bottom: 2px solid #1976d2; display: inline-block; padding-bottom: 5px;">Personal Information</div>
        <div class="info-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
                <strong>Email</strong>
                <?= htmlspecialchars($student_email) ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
                <strong>Phone / Mobile</strong>
                <?= htmlspecialchars($parent_mobile ?: $emergency_contact ?: "N/A") ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
                <strong>Date of Birth</strong>
                <?= $date_of_birth ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
                <strong>Gender</strong>
                <?= htmlspecialchars($gender) ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
                <strong>Address</strong>
                <?= htmlspecialchars("$address, $city, $state - $pincode") ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px; box-shadow: 0 3px 10px rgba(0,0,0,0.05);">
                <strong>Emergency Contact</strong>
                <?= htmlspecialchars($emergency_contact) ?>
            </div>
        </div>

        <div class="section-title" style="font-size: 20px; color: #1976d2; margin-bottom: 15px; border-bottom: 2px solid #1976d2; display: inline-block; padding-bottom: 5px;">Academic Details</div>
        <div class="info-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Admission Date</strong>
                <?= $admission_date ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Course</strong>
                <?= htmlspecialchars($course_name) ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Batch</strong>
                <?= htmlspecialchars($batch_name) ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Admission Status</strong>
                <?= htmlspecialchars($profile['admission_status'] ?? "N/A") ?>
            </div>
        </div>

        <div class="section-title" style="font-size: 20px; color: #1976d2; margin-bottom: 15px; border-bottom: 2px solid #1976d2; display: inline-block; padding-bottom: 5px;">Parent / Guardian Details</div>
        <div class="info-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Name</strong>
                <?= htmlspecialchars($parent_name) ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Relation</strong>
                <?= htmlspecialchars($parent_relation) ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Mobile</strong>
                <?= htmlspecialchars($parent_mobile) ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Email</strong>
                <?= htmlspecialchars($parent_email) ?>
            </div>
            <div class="info-box" style="background: #f5f7fb; padding: 20px; border-radius: 10px;">
                <strong>Occupation</strong>
                <?= htmlspecialchars($parent_occupation) ?>
            </div>
        </div>

        <?php if (!empty($remarks)): ?>
        <div class="section-title" style="font-size: 20px; color: #1976d2; margin-bottom: 15px; border-bottom: 2px solid #1976d2; display: inline-block; padding-bottom: 5px;">Remarks</div>
        <div class="info-box remarks-box" style="background: #fff3cd; color: #856404; border: 1px solid #ffeeba; padding: 20px; border-radius: 10px;">
            <?= htmlspecialchars($remarks) ?>
        </div>
        <?php endif; ?>

    </div>
</div>


</body>
</html>
<?php include('../layouts/footer.php');  ?>