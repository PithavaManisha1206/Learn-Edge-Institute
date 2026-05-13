<?php
session_start();
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_faculty.php'); // make sure this is faculty sidebar

// Check if faculty is logged in
if (!isset($_SESSION['faculty_id'])) {
    header("Location: ../../faculty_login.php");
    exit();
}

$faculty_id = $_SESSION['faculty_id'];

// Fetch faculty details from users and faculty_profiles
$query = "
    SELECT u.name, u.email, u.mobile,
           f.employee_code, f.joining_date, f.qualification, f.experience_years, f.specialization
    FROM users u
    LEFT JOIN faculty_profiles f ON u.id = f.user_id
    WHERE u.id = '$faculty_id'
";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $faculty = mysqli_fetch_assoc($result);
} else {
    echo "<div style='color:red; text-align:center;'>Faculty profile not found.</div>";
    exit;
}
?>


<div class="container">
    <h3>Profile Details</h3>

    <div class="profile-detail"><strong>Name:</strong> <?php echo htmlspecialchars($faculty['name']); ?></div>
    <div class="profile-detail"><strong>Email:</strong> <?php echo htmlspecialchars($faculty['email']); ?></div>
    <div class="profile-detail"><strong>Mobile:</strong> <?php echo htmlspecialchars($faculty['mobile']); ?></div>
    <div class="profile-detail"><strong>Employee Code:</strong> <?php echo htmlspecialchars($faculty['employee_code']); ?></div>
    <div class="profile-detail"><strong>Joining Date:</strong> <?php echo date('d M Y', strtotime($faculty['joining_date'])); ?></div>
    <div class="profile-detail"><strong>Qualification:</strong> <?php echo htmlspecialchars($faculty['qualification']); ?></div>
    <div class="profile-detail"><strong>Experience:</strong> <?php echo (int)$faculty['experience_years']; ?> Years</div>
    <div class="profile-detail"><strong>Specialization:</strong> <?php echo htmlspecialchars($faculty['specialization']); ?></div>

    <a href="update.php" class="btn-back">Edit Profile</a>
    <a href="../dashboard.php" class="btn-back">Back</a>
</div>

<?php include('../../layouts/footer.php'); ?>
