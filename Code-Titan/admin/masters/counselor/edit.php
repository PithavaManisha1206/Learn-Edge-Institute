<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

$id = $_GET['id'];

$query = "  SELECT 
        cp.id AS counselor_id,
        cp.user_id,
        cp.employee_code,
        cp.joining_date,
        cp.experience_years,
        cp.qualification,
        cp.remarks,
        u.name,
        u.email,
        u.mobile,
        u.gender,
        u.status
    FROM counselor_profiles cp
    INNER JOIN users u ON cp.user_id = u.id
    WHERE cp.id = '$id'";

$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>
<style>
/* Page Heading */
.main-content h2 {
    font-weight: 600;
    color: #2c3e50;
    margin-bottom: 15px;
}

/* Form Container */
.main-content form {
    background: #ffffff;
    padding: 25px 30px;
    border-radius: 14px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.08);
    max-width: 1100px;
}

/* Labels */
.main-content label {
    font-weight: 500;
    color: #555;
    margin-bottom: 6px;
}

/* Inputs & Select */
.form-control {
    border-radius: 10px;
    border: 1px solid #ddd;
    padding: 10px 14px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #0a3d62;
    box-shadow: 0 0 0 0.15rem rgba(78,115,223,.25);
}

/* Textarea */
textarea.form-control {
    min-height: 100px;
    resize: vertical;
}

/* Row spacing */
.row > div {
    margin-bottom: 15px;
}

/* Buttons */
.btn {
    padding: 9px 22px;
    font-size: 14px;
    border-radius: 30px;
    font-weight: 500;
}

.btn-primary {
    background: linear-gradient(135deg, #0a3d62, #0a3d62);
    border: none;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #0a3d62, #0a3d62);
}

/* Back button */
.btn-secondary {
    background: #8c949eff;
    color: #1f2937;
    border: none;
}

.btn-secondary:hover {
    background: #d1d5db;
}
/* Button spacing */
.btn + .btn {
    margin-left: 10px;
}

/* Mobile Friendly */
@media (max-width: 768px) {
    .main-content form {
        padding: 20px;
    }
}
</style>


<div class="main-content" style="padding:20px;">
    <h1>Edit Counselor Profile</h1>
<br>
    <form method="POST" action="edit_code.php">

        <input type="hidden" name="counselor_id" value="<?php echo $row['counselor_id']; ?>">
        <input type="hidden" name="user_id" value="<?php echo $row['user_id']; ?>">

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Employee Code</label>
                <input type="text" name="employee_code" class="form-control"
                       value="<?php echo $row['employee_code']; ?>" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Name</label>
                <input type="text" name="name" class="form-control"
                       value="<?php echo $row['name']; ?>" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       value="<?php echo $row['email']; ?>" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Mobile</label>
                <input type="text" name="mobile" class="form-control"
                       value="<?php echo $row['mobile']; ?>" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" <?php if($row['gender']=='Male') echo 'selected'; ?>>Male</option>
                    <option value="Female" <?php if($row['gender']=='Female') echo 'selected'; ?>>Female</option>
                    <option value="Other" <?php if($row['gender']=='Other') echo 'selected'; ?>>Other</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Status</label>
                <select name="status" class="form-control" required>
                    <option value="1" <?php if($row['status']==1) echo 'selected'; ?>>Active</option>
                    <option value="0" <?php if($row['status']==0) echo 'selected'; ?>>Inactive</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label>Joining Date</label>
                <input type="date" name="joining_date" class="form-control"
                       value="<?php echo $row['joining_date']; ?>" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Experience (Years)</label>
                <input type="number" name="experience_years" class="form-control"
                       value="<?php echo $row['experience_years']; ?>" required>
            </div>

            <div class="col-md-4 mb-3">
                <label>Qualification</label>
                <input type="text" name="qualification" class="form-control"
                       value="<?php echo $row['qualification']; ?>">
            </div>

            <div class="col-md-12 mb-3">
                <label>Remarks</label>
                <textarea name="remarks" class="form-control"><?php echo $row['remarks']; ?></textarea>
            </div>
        </div>

        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="list.php" class="btn btn-secondary">Back</a>

    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
