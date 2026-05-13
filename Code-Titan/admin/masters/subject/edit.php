<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = $_GET['id'];

// Fetch subject data
$sql = "SELECT * FROM subjects WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) != 1) {
    echo "<script>alert('Invalid Subject ID'); window.location='list.php';</script>";
    exit;
}

$subject = mysqli_fetch_assoc($result);
?>
<style>
/* Page background */
.main-content {
    background: #f4f6f9;
    padding: 30px;
    font-family: 'Segoe UI', sans-serif;
}

/* Form card */
.form-card {
    max-width: 600px;
    margin: auto;
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.08);
}

/* Title */
.form-card h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
    font-weight: 600;
}

/* Table layout */
.form-table {
    width: 100%;
    border-collapse: collapse;
}

.form-table td {
    padding: 10px;
}

/* Labels */
.form-table label {
    font-weight: 600;
    color: #555;
    font-size: 14px;
}

/* Inputs */
.form-control {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.form-control:focus {
    border-color: #0d6efd;
    outline: none;
    box-shadow: 0 0 0 2px rgba(13,110,253,0.15);
}

/* Buttons */
.btn {
    padding: 8px 16px;
    font-size: 14px;
    border-radius: 6px;
    border: none;
    text-decoration: none;
    color: #fff;
}

.btn-primary {
    background: #0a3d62;
}

.btn-primary:hover {
    background: #0a3d62;
}

.btn-secondary {
    background: #6c757d;
}

.btn-secondary:hover {
    background: #565e64;
}

/* Button row */
.form-actions {
    display: flex;
    justify-content: space-between;
    margin-top: 15px;
}

/* Responsive */
@media (max-width: 600px) {
    .form-card {
        padding: 20px;
    }
}
</style>

<div class="main-content">
    <h2>Edit Subject</h2>
<br>
    <form method="post" action="edit_code.php">
        <input type="hidden" name="id" value="<?php echo $subject['id']; ?>">

        <div class="form-group">
            <label>Subject Name</label>
            <input type="text" name="subject_name" class="form-control"
                   value="<?php echo $subject['subject_name']; ?>" required>
        </div>

        <div class="form-group">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                <option value="">-- Select Course --</option>
                <?php
                $course_sql = "SELECT id, course_name FROM courses WHERE status = 1";
                $course_res = mysqli_query($conn, $course_sql);

                while ($row = mysqli_fetch_assoc($course_res)) {
                    $selected = ($row['id'] == $subject['course_id']) ? 'selected' : '';
                ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>>
                        <?php echo $row['course_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="active"   <?php if ($subject['status'] == 'active') echo 'selected'; ?>>Active</option>
                <option value="inactive" <?php if ($subject['status'] == 'inactive') echo 'selected'; ?>>Inactive</option>
            </select>
        </div>
<br>
        <button type="submit" name="submit" class="btn btn-primary">
            Update Subject
        </button>

        <a href="list.php" class="btn btn-secondary">
            ← Back
        </a>
    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
