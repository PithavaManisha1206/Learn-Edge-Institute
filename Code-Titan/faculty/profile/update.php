<?php
session_start();
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_faculty.php');

if (!isset($_SESSION['faculty_id'])) {
    header("Location: faculty_login.php");
    exit();
}

$user_id = $_SESSION['faculty_id'];

// Initialize variables
$user = [
    'name' => '',
    'email' => '',
    'mobile' => '',
];
$faculty = [
    'employee_code' => '',
    'joining_date' => '',
    'qualification' => '',
    'experience_years' => '',
    'specialization' => ''
];

// Fetch user data
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
if ($user_query && mysqli_num_rows($user_query) > 0) {
    $user = mysqli_fetch_assoc($user_query);
}

// Fetch faculty profile data
$faculty_query = mysqli_query($conn, "SELECT * FROM faculty_profiles WHERE user_id='$user_id'");
if ($faculty_query && mysqli_num_rows($faculty_query) > 0) {
    $faculty = mysqli_fetch_assoc($faculty_query);
}

// Update on form submit
if (isset($_POST['update_profile'])) {
    // Sanitize inputs
    $name           = mysqli_real_escape_string($conn, $_POST['name'] ?? '');
    $email          = mysqli_real_escape_string($conn, $_POST['email'] ?? '');
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile'] ?? '');

    $employee_code  = mysqli_real_escape_string($conn, $_POST['employee_code'] ?? '');
    $joining_date   = mysqli_real_escape_string($conn, $_POST['joining_date'] ?? '');
    $qualification  = mysqli_real_escape_string($conn, $_POST['qualification'] ?? '');
    $experience_years = intval($_POST['experience_years'] ?? 0);
    $specialization = mysqli_real_escape_string($conn, $_POST['specialization'] ?? '');

    // Password update
    $pass_sql = '';
    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $pass_sql = ", password='$password'";
    }

   

    // Update users table
    $sql_user = "UPDATE users SET
                    name='$name',
                    email='$email',
                    mobile='$mobile'
                    $pass_sql
                    $pic_sql
                 WHERE id='$user_id'";

    // Update faculty_profiles table
    $sql_faculty = "UPDATE faculty_profiles SET
                        employee_code='$employee_code',
                        joining_date='$joining_date',
                        qualification='$qualification',
                        experience_years=$experience_years,
                        specialization='$specialization'
                    WHERE user_id='$user_id'";

    // Execute both queries
    $user_updated = mysqli_query($conn, $sql_user);
    $faculty_updated = mysqli_query($conn, $sql_faculty);

    if ($user_updated && $faculty_updated) {
        echo "<script>alert('Profile Updated Successfully'); window.location='../dashboard.php';</script>";
        exit;
    } else {
        echo "<div style='color:red;'>Database Error: " . mysqli_error($conn) . "</div>";
    }
}
?>



<div class="container">
    <h3>Update Profile</h3>

    <form method="post" enctype="multipart/form-data">

        <div>
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>

         <div>
          <label>Mobile</label>
           <input type="text" name="mobile" value="<?php echo htmlspecialchars($user['mobile']); ?>">
         </div>

        <div>
            <label>Employee Code</label>
            <input type="text" name="employee_code" value="<?php echo htmlspecialchars($faculty['employee_code']); ?>" required>
        </div>

        <div>
            <label>Joining Date</label>
            <input type="date" name="joining_date" value="<?php echo htmlspecialchars($faculty['joining_date']); ?>" required>
        </div>

        <div>
            <label>Qualification</label>
            <input type="text" name="qualification" value="<?php echo htmlspecialchars($faculty['qualification']); ?>" required>
        </div>

        <div>
            <label>Experience Years</label>
            <input type="number" min="0" name="experience_years" value="<?php echo htmlspecialchars($faculty['experience_years']); ?>" required>
        </div>

        <div>
            <label>Specialization</label>
            <input type="text" name="specialization" value="<?php echo htmlspecialchars($faculty['specialization']); ?>" required>
        </div>

        <div>
            <label>Password (Leave blank if no change)</label>
            <input type="password" name="password">
        </div>

        <button type="submit" name="update_profile">Update Profile</button>
    </form>
</div>

<?php include('../../layouts/footer.php'); ?>
