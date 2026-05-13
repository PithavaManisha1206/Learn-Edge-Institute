<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

$id = $_GET['id'];

$sql = "
    SELECT
        fp.id AS faculty_id,
        fp.user_id,
        fp.employee_code,
        fp.joining_date,
        fp.qualification,
        fp.experience_years,
        fp.specialization,
        u.name,
        u.email,
        u.mobile,
        u.gender,
        u.status
    FROM faculty_profiles fp
    INNER JOIN users u ON fp.user_id = u.id
    WHERE fp.id = '$id'
";

$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>
<style>
/* Page background */
body {
    background: #eef2f7;
    font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
}

/* Main content wrapper */
.main-content {
    padding: 30px;
}

/* Page heading */
.main-content h2 {
    font-size: 22px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 20px;
}

/* Form card */
.main-content form {
    background: #ffffff;
    padding: 30px;
    border-radius: 16px;
    box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
    max-width: 1100px;
}

/* Labels */
.main-content label {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 6px;
}

/* Inputs & selects */
.form-control {
    border-radius: 10px;
    border: 1px solid #d1d5db;
    padding: 10px 14px;
    font-size: 14px;
    transition: all 0.25s ease;
}

/* Focus effect */
.form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.25);
}

/* Disabled fields look clean */
.form-control:disabled {
    background: #f3f4f6;
    cursor: not-allowed;
}

/* Buttons */
.btn {
    padding: 10px 26px;
    font-size: 14px;
    border-radius: 30px;
    font-weight: 600;
}

/* Update button */
.btn-primary {
    background: linear-gradient(135deg, #0a3d62, #0a3d62);
    border: none;
}

.btn-primary:hover {
    opacity: 0.9;
}

/* Back button */
.btn-secondary {
    background: #e5e7eb;
    color: #1f2937;
    border: none;
}

.btn-secondary:hover {
    background: #d1d5db;
}

/* Button spacing */
.btn + .btn {
    margin-left: 12px;
}

/* Section spacing */
.row {
    margin-bottom: 5px;
}

/* Responsive */
@media (max-width: 768px) {
    .main-content {
        padding: 20px;
    }

    .main-content form {
        padding: 20px;
    }

    .main-content h2 {
        font-size: 20px;
        text-align: center;
    }

    .btn {
        width: 100%;
        margin-bottom: 10px;
    }

    .btn + .btn {
        margin-left: 0;
    }
}
</style>

<div class="main-content">
    <h1>Edit Faculty Profile</h1>
 <br>
    <form method="POST" action="edit_code.php">

        <input type="hidden" name="faculty_id" value="<?php echo $row['faculty_id']; ?>">
        <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">

        <div class="row">

            <div class="col-md-4 mb-3">
                <label>Employee Code</label>
                <input type="text" name="employee_code" class="form-control"
                       value="<?php echo $row['employee_code']; ?>" required>
            </div>
 <br>
            <div class="col-md-4 mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?php echo $row['name']; ?>" required>
            </div>
 <br>
            <div class="col-md-4 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo $row['email']; ?>" required>
            </div>
 <br>
            <div class="col-md-4 mb-3">
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control"
                       value="<?php echo $row['mobile']; ?>" required>
            </div>
 <br>
            <div class="col-md-4 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" <?php if($row['gender']=='Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($row['gender']=='Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if($row['gender']=='Other') echo 'selected'; ?>>Other</option>
                </select>
            </div>
 <br>
            <div class="col-md-4 mb-3">
                <label>Status</label>
                <!-- <select name="status" class="form-control" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select> -->
                <select name="status" class="form-control" required>
    <option value="active" <?php if ($row['status'] == 'active') echo 'selected'; ?>>
        Active
    </option>
    <option value="inactive" <?php if ($row['status'] == 'inactive') echo 'selected'; ?>>
        Inactive
    </option>
</select>

            </div>
 <br>
            <div class="col-md-4 mb-3">
                <label>Joining Date</label>
                <input type="date" name="joining_date" class="form-control"
                       value="<?php echo $row['joining_date']; ?>" required>
            </div>
 <br>
            <div class="col-md-4 mb-3">
                <label>Qualification</label>
                <input type="text" name="qualification" class="form-control"
                       value="<?php echo $row['qualification']; ?>">
            </div>
 <br>
            <div class="col-md-4 mb-3">
                <label>Experience (Years)</label>
                <input type="number" name="experience_years" class="form-control"
                       value="<?php echo $row['experience_years']; ?>" required>
            </div>
 <br>
            <div class="col-md-12 mb-3">
                <label>Specialization</label>
                <input type="text" name="specialization" class="form-control"
                       value="<?php echo $row['specialization']; ?>">
            </div>
 <br>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="list.php" class="btn btn-secondary">Back</a>

    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
