<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

/* INSERT INQUIRY */
if (isset($_POST['submit'])) {

    $student_name          = $_POST['student_name'];
    $mobile                = $_POST['mobile'];
    $email                 = $_POST['email'];
    $course_id             = $_POST['course_id'];
    $source                = $_POST['source'];
    $status_id             = $_POST['status_id'];
    $assigned_counselor  = $_POST['assigned_counselor'];

   $sql = "INSERT INTO inquiries 
            (student_name, mobile, email, course_id, source, status_id, assigned_counselor, created_at)
            VALUES
            ('$student_name', '$mobile', '$email', '$course_id', '$source', '$status_id', '$assigned_counselor', NOW())";


    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Inquiry added successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<div class="main-content">
    <h2>Add Inquiry</h2>

    <form method="post">
        <div class="form-group">
            <label>Student Name</label>
            <input type="text" name="student_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Mobile</label>
            <input type="text" name="mobile" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>

        <div class="form-group">
            <label>Course ID</label>
            <input type="number" name="course_id" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Source</label>
            <input type="text" name="source" class="form-control">
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status_id" class="form-control" required>
                <option value="">Select Status</option>
                <option value="1">New</option>
                <option value="2">Follow Up</option>
                <option value="3">Converted</option>
            </select>
        </div>

        <div class="form-group">
            <label>Assigned Counselor</label>
            <input type="text" name="assigned_counselor" class="form-control">
        </div>

        <button type="submit" name="submit" class="btn btn-primary">
            Add Inquiry
        </button>
    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
------counselor <add class="php----"></add>
<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

if (isset($_POST['submit'])) {

    // USERS TABLE DATA
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $password = md5($_POST['password']); // basic encryption
    $gender   = $_POST['gender'];
    $address  = $_POST['address'];
        $status = ($_POST['status'] == 1) ? 'active' : 'inactive';

    //$status   = $_POST['status'];
    $role     = 'counselor';

    // COUNSELOR TABLE DATA
    $employee_code     = $_POST['employee_code'];
    $joining_date      = $_POST['joining_date'];
    $experience_years  = $_POST['experience_years'];
    $qualification     = $_POST['qualification'];
    $remarks           = $_POST['remarks'];

    // Insert into users table
    $userQuery = "
        INSERT INTO users (name, email, mobile, password, role, status, gender, address)
        VALUES ('$name', '$email', '$mobile', '$password', '$role', '$status', '$gender', '$address')
    ";

    if (mysqli_query($conn, $userQuery)) {

        $user_id = mysqli_insert_id($conn);

        // Insert into counselor_profiles table
        $counselorQuery = "
            INSERT INTO counselor_profiles 
            (user_id, employee_code, joining_date, experience_years, qualification, remarks)
            VALUES 
            ('$user_id', '$employee_code', '$joining_date', '$experience_years', '$qualification', '$remarks')
        ";

        if (mysqli_query($conn, $counselorQuery)) {
            echo "<script>alert('Counselor added successfully'); window.location='list.php';</script>";
        } else {
            echo "<script>alert('Counselor insert failed');</script>";
        }

    } else {
        echo "<script>alert('User insert failed');</script>";
    }
}
?>
<style>
/* Page Background */
body {
    background: #f4f6fb;
}

/* Main Content */
.main-content {
    padding: 25px 30px;
}

/* Page Title */
.main-content h1 {
    font-size: 24px;
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 10px;
}

/* Section Titles */
.main-content h3 {
    font-size: 16px;
    font-weight: 600;
    color: #4e73df;
    margin-bottom: 15px;
    border-left: 4px solid #4e73df;
    padding-left: 10px;
}

/* Form Card */

.main-content form {
    background: #ffffff;
    padding: 30px;
    border-radius: 14px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.08);
    max-width: 1150px;
}

/* Labels */
.main-content label {
    font-size: 13px;
    font-weight: 600;
    color: #555;
    margin-bottom: 6px;
}

/* Inputs, Select, Textarea */
.form-control {
    border-radius: 10px;
    border: 1px solid #d1d3e2;
    padding: 10px 14px;
    font-size: 14px;
    transition: all 0.3s ease;
}

/* Focus Effect */
.form-control:focus {
    border-color: #2e3a5dff;
    box-shadow: 0 0 0 3px rgba(78,115,223,0.25);
}

/* Textarea Height */
textarea.form-control {
    min-height: 90px;
    resize: vertical;
}

/* HR Divider */
hr {
    border-top: 1px dashed #d1d3e2;
    margin: 30px 0;
}

/* Buttons */
.btn {
    padding: 10px 26px;
    font-size: 14px;
    border-radius: 30px;
    font-weight: 600;
}

/* Save Button */
.btn-success {
    background: linear-gradient(135deg, #1cc88a, #17a673);
    border: none;
}

.btn-success:hover {
    background: linear-gradient(135deg, #17a673, #12855f);
}

/* Back Button */
.btn-secondary {
    background: #e4e6ef;
    color: #333;
    border: none;
}

.btn-secondary:hover {
    background: #d6d8e2;
}

/* Button Spacing */
.btn + .btn {
    margin-left: 10px;
}

/* Responsive */
@media (max-width: 768px) {
    .main-content form {
        padding: 20px;
    }

    .main-content h1 {
        font-size: 20px;
    }
    
}
</style>


<div class="main-content">
    <h1>Add Counselor Profile</h1>
<br>
    <form method="POST">

        <h3>User Details</h3>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <div class="col-md-12 mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>
        </div>

        <hr>

        <h3>Counselor Details</h3>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Employee Code</label>
                <input type="text" name="employee_code" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Joining Date</label>
                <input type="date" name="joining_date" class="form-control" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Experience (Years)</label>
                <input type="number" name="experience_years" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Qualification</label>
                <input type="text" name="qualification" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Remarks</label>
                <input type="text" name="remarks" class="form-control">
            </div>
        </div>
<br>
        <button type="submit" name="submit" class="btn btn-success">
            Save Counselor
        </button>
<a href="list.php" class="btn btn-secondary ms-2">
    ← Back
</a>
       

    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
-------------dashboard------------$_COOKIE


<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

/* DASHBOARD COUNTS */
$courses     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM courses"))['t'];
$batches     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM batches"))['t'];
$inquiries   = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM inquiries"))['t'];
$subjects    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM subjects"))['t'];
$counselors  = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM counselor_profiles"))['t'];
$faculty     = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM faculty_profiles"))['t'];
$payments    = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) t FROM fee_payments"))['t'];
?>

<style>
.dashboard {
    padding: 25px;
}

.dashboard h1 {
    font-size: 26px;
    font-weight: 600;
    margin-bottom: 20px;
    color: #0a3d62;
}

.cards {
    display: flex;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

.card {
    background: #fff;
    border-radius: 10px;
    padding: 22px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-5px);
}

.card h3 {
    font-size: 16px;
    color: #666;
    margin-bottom: 10px;
}

.card p {
    font-size: 30px;
    font-weight: 700;
    color: #0a3d62;
}

.card span {
    font-size: 13px;
    color: #999;
}
</style>

<div class="main-content">
    <div class="dashboard">
        <h1>Admin Dashboard</h1>

        <div class="cards">
            <div class="card">
                <h3>Total Courses</h3>
                <p><?= $courses ?></p>
                <span>Active & Inactive</span>
            </div>

            <div class="card">
                <h3>Total Batches</h3>
                <p><?= $batches ?></p>
                <span>All batches</span>
            </div>

            <div class="card">
                <h3>Total Subjects</h3>
                <p><?= $subjects ?></p>
                <span>Course subjects</span>
            </div>

            <div class="card">
                <h3>Total Inquiries</h3>
                <p><?= $inquiries ?></p>
                <span>Student inquiries</span>
            </div>

            <div class="card">
                <h3>Counselors</h3>
                <p><?= $counselors ?></p>
                <span>Staff counselors</span>
            </div>

            <div class="card">
                <h3>Faculty</h3>
                <p><?= $faculty ?></p>
                <span>Teaching staff</span>
            </div>

            <div class="card">
                <h3>Fee Payments</h3>
                <p><?= $payments ?></p>
                <span>Total receipts</span>
            </div>
        </div>
    </div>
</div>

<?php include('../../layouts/footer.php'); ?>

