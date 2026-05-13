<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

if (!isset($_GET['id'])) {
    die("Invalid Request");
}

$id = $_GET['id'];

$query = "SELECT * FROM courses WHERE id = '$id'";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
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

/* Labels */
.form-group label {
    font-weight: 600;
    margin-bottom: 6px;
    display: block;
    color: #1f1c1cff;
}

/* Inputs */
.form-control {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #171515ff;
    font-size: 20px;
}

.form-control:focus {
    border-color: #0f1e34ff;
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
}

.btn-primary {
    background: #0a3d62;
    color: #fff;
}

.btn-primary:hover {
    background: #0a3d62;
}

.btn-secondary {
    background: #6c757d;
    color: #fff;
}

.btn-secondary:hover {
    background: #565e64;
}

/* Button group */
.btn-group {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

/* Mobile responsive */
@media (max-width: 600px) {
    .form-card {
        padding: 20px;
    }
}
</style>

<div class="main-content">
    <h1>Edit Course</h1>
<br>
    <form method="post" action="edit_code.php">
        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">

        <label>Course Name</label><br>
        <input type="text" name="course_name" value="<?php echo $row['course_name']; ?>" required><br><br>

        <label>Description</label><br>
        <textarea name="description" required><?php echo $row['description']; ?></textarea><br><br>

        <label>Status</label><br>
        <select name="status">
            <option value="active" <?php if ($row['status']=="active") echo "selected"; ?>>Active</option>
            <option value="inactive" <?php if ($row['status']=="inactive") echo "selected"; ?>>Inactive</option>
        </select><br><br>
 <button type="submit" class="btn btn-primary">
             Update Course
        </button>
       <a href="list.php" class="btn btn-secondary me-2">
    ← Back
</a>

</div>
</div>
    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
