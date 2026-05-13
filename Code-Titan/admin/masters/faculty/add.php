<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

if (isset($_POST['submit'])) {

    /* USERS TABLE DATA */
    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $mobile   = $_POST['mobile'];
    $password = md5($_POST['password']); // basic encryption
    $gender   = $_POST['gender'];
    $address  = $_POST['address'];
    $status   = ($_POST['status'] == 1) ? 'active' : 'inactive';
    $role     = 'faculty';

    /* FACULTY PROFILE DATA */
    $employee_code    = $_POST['employee_code'];
    $joining_date     = $_POST['joining_date'];
    $experience_years = $_POST['experience_years'];
    $qualification    = $_POST['qualification'];
    $specialization   = $_POST['specialization'];

    /* INSERT INTO USERS TABLE */
    $userQuery = "
        INSERT INTO users 
        (name, email, mobile, password, role, status, gender, address)
        VALUES 
        ('$name', '$email', '$mobile', '$password', '$role', '$status', '$gender', '$address')
    ";

    if (mysqli_query($conn, $userQuery)) {

        $user_id = mysqli_insert_id($conn);

        /* INSERT INTO FACULTY PROFILES TABLE */
        $facultyQuery = "
            INSERT INTO faculty_profiles
            (user_id, employee_code, joining_date, experience_years, qualification, specialization)
            VALUES
            ('$user_id', '$employee_code', '$joining_date', '$experience_years', '$qualification', '$specialization')
        ";

        if (mysqli_query($conn, $facultyQuery)) {
            echo "<script>
                    alert('Faculty added successfully');
                    window.location='list.php';
                  </script>";
        } else {
            echo "<script>alert('Faculty profile insert failed');</script>";
        }

    } else {
        echo "<script>alert('User insert failed');</script>";
    }
}
?>
<style>
    /* Page Wrapper */
.main-content {
    background: #f4f6f9;
    padding: 25px;
    border-radius: 10px;
}

/* Page Heading */
.main-content h2 {
    font-weight: 600;
    color: #0e1419ff;
    margin-bottom: 20px;
}

/* Section Titles */
.main-content h5 {
    font-weight: 600;
    color: #060606ff;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 2px solid #dee2e6;
}

/* Form Container */
form {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.08);
}

/* Labels */
form label {
    font-weight: 500;
    margin-bottom: 6px;
    color: #333;
}

/* Inputs & Select */
.form-control {
    border-radius: 6px;
    border: 1px solid #ced4da;
    padding: 10px 12px;
    transition: all 0.3s ease;
}

/* Input Focus */
.form-control:focus {
    border-color: #0a3d62;
    box-shadow: 0 0 0 0.15rem rgba(10, 61, 98, 0.25);
}

/* Textarea */
textarea.form-control {
    resize: none;
}

/* Divider */
hr {
    margin: 30px 0;
    border-top: 1px solid #dee2e6;
}

/* Buttons */
.btn-success {
    background-color: #0a3d62 !important;
    border: none;
    padding: 10px 22px;
    font-size: 15px;
    border-radius: 6px;
    transition: 0.3s ease;
}

.btn-success:hover {
    background-color: #08304e !important;
}

.btn-secondary {
    padding: 10px 20px;
    border-radius: 6px;
        background-color: #767d8eff !important;

}

/* Button Spacing */
.btn + .btn {
    margin-left: 8px;
}

/* Responsive Improvements */
@media (max-width: 768px) {
    .main-content {
        padding: 15px;
    }

    form {
        padding: 18px;
    }
}

    </style>

<div class="main-content">
    <h1>Add Faculty Profile</h1>
<br>
    <form method="POST">

        <h2>User Details</h2>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
<br>
            <div class="col-md-4 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
<br>
            <div class="col-md-4 mb-3">
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control" required>
            </div>
<br>
            <div class="col-md-4 mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
<br>
            <div class="col-md-4 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">Select</option>
                    <option>Male</option>
                    <option>Female</option>
                    <option>Other</option>
                </select>
            </div>
<br>
            <div class="col-md-4 mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>
<br>
            <div class="col-md-12 mb-3">
                <label>Address</label>
                <textarea name="address" class="form-control"></textarea>
            </div>
        </div>

        <hr>
<br>
        <h2>Faculty Details</h2>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Employee Code</label>
                <input type="text" name="employee_code" class="form-control" required>
            </div>
<br>
            <div class="col-md-4 mb-3">
                <label>Joining Date</label>
                <input type="date" name="joining_date" class="form-control" required>
            </div>
<br>
            <div class="col-md-4 mb-3">
                <label>Experience (Years)</label>
                <input type="number" name="experience_years" class="form-control" required>
            </div>
<br>
            <div class="col-md-6 mb-3">
                <label>Qualification</label>
                <input type="text" name="qualification" class="form-control">
            </div>
<br>
            <div class="col-md-6 mb-3">
                <label>Specialization</label>
                <input type="text" name="specialization" class="form-control">
            </div>
            <br>
        </div>
        <br>
        <button type="submit" name="submit" class="btn btn-success">
            Save Faculty
        </button>

        <a href="list.php" class="btn btn-secondary ms-2">
            ← Back
        </a>

    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
