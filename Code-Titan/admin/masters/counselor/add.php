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
    background: linear-gradient(135deg, #f4f6fb, #eef1f7);
    font-family: 'Segoe UI', sans-serif;
}

/* Main Content */
.main-content {
    padding: 30px 40px;
}

/* Page Title */
.main-content h1 {
    font-size: 26px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 25px;
}

/* Main Form Card */
.main-content form {
    background: #ffffff;
    padding: 35px;
    border-radius: 18px;
    box-shadow: 0 20px 50px rgba(0,0,0,0.08);
    max-width: 1200px;
}

/* Section Box */
.form-section {
    background: #f9fbff;
    border-radius: 14px;
    padding: 25px;
    margin-bottom: 35px;
    border: 1px solid #e3e7f1;
}

/* Section Titles */
.form-section h3 {
    font-size: 17px;
    font-weight: 700;
    color: #4e73df;
    margin-bottom: 20px;
    border-left: 5px solid #4e73df;
    padding-left: 12px;
}

/* Labels */
label {
    font-size: 13px;
    font-weight: 600;
    color: #555;
}

/* Inputs */
.form-control {
    border-radius: 10px;
    border: 1px solid #d1d3e2;
    padding: 10px 14px;
    font-size: 14px;
    background: #fff;
}

/* Focus */
.form-control:focus {
    border-color: #4e73df;
    box-shadow: 0 0 0 3px rgba(78,115,223,0.25);
}

/* Table-like spacing */
.row > div {
    padding: 10px;
}

/* Textarea */
textarea.form-control {
    min-height: 90px;
}

/* Divider */
hr {
    display: none;
}

/* Buttons */
.btn {
    padding: 12px 28px;
    font-size: 14px;
    border-radius: 30px;
    font-weight: 600;
}

.btn-success {
    background: linear-gradient(135deg, #0a3d62, #0a3d62);
    border: none;
}

.btn-success:hover {
    background: linear-gradient(135deg, #0a3d62, #0a3d62);
}

.btn-secondary {
    background: #e4e6ef;
    border: none;
    color: #333;
}

.btn-secondary:hover {
    background: #d6d8e2;
}

/* Buttons Row */
.form-actions {
    text-align: right;
    margin-top: 20px;
}

/* Responsive */
@media (max-width: 768px) {
    .main-content {
        padding: 20px;
    }
    .main-content form {
        padding: 25px;
    }
}

    </style>


<div class="main-content">
    <h1>Add Counselor Profile</h1>
<br>
    <form method="POST">

        <h1>User Details</h1>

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
<br>
        <h1>---Counselor Details---</h1>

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
