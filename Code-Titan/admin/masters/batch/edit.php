<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

if (!isset($_GET['id'])) {
    header("Location: list.php");
    exit;
}

$id = $_GET['id'];

$sql = "SELECT * FROM batches WHERE id='$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) != 1) {
    echo "<script>alert('Invalid Batch ID'); window.location='list.php';</script>";
    exit;
}

$batch = mysqli_fetch_assoc($result);
?>
<style>
.edit-card {
    max-width: 900px;
    margin: 30px auto;
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.edit-card h2 {
    margin-bottom: 25px;
    font-weight: 600;
    color: #333;
    border-bottom: 2px solid #f0f0f0;
    padding-bottom: 10px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.form-group label {
    font-weight: 500;
    margin-bottom: 6px;
    display: block;
    color: #555;
}

.form-control {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

.form-control:focus {
    outline: none;
    border-color: #0d6efd;
    box-shadow: 0 0 0 2px rgba(13,110,253,0.15);
}

.full-width {
    grid-column: span 2;
}

.action-buttons {
    margin-top: 25px;
    display: flex;
    gap: 12px;
}

.btn-primary {
    background:#0a3d62;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 14px;
    color: #fff;
}

.btn-secondary {
    background: #6c757d;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-size: 14px;
    color: #fff;
    text-decoration: none;
}

.btn-primary:hover { background: #0a3d62; }
.btn-secondary:hover { background: #5c636a; }

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="main-content" style="padding:20px;">
    <h1>Edit Batch</h1>
<br>
    <form method="post" action="edit_code.php">
        <input type="hidden" name="id" value="<?php echo $batch['id']; ?>">

        <div class="form-group">
            <label>Batch Name</label>
            <input type="text" name="batch_name" class="form-control"
                   value="<?php echo $batch['batch_name']; ?>" required>
        </div>

        <div class="form-group">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                <option value="">-- Select Course --</option>
                <?php
                $course_sql = "SELECT id, course_name FROM courses WHERE status=1";
                $course_res = mysqli_query($conn, $course_sql);
                while ($row = mysqli_fetch_assoc($course_res)) {
                    $selected = ($row['id'] == $batch['course_id']) ? 'selected' : '';
                ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo $selected; ?>>
                        <?php echo $row['course_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="form-group">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control"
                   value="<?php echo $batch['start_time']; ?>" required>
        </div>

        <div class="form-group">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control"
                   value="<?php echo $batch['end_time']; ?>" required>
        </div>

        <div class="form-group">
            <label>Capacity</label>
            <input type="number" name="capacity" class="form-control"
                   value="<?php echo $batch['capacity']; ?>" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="active"   <?php if ($batch['status']=='active') echo 'selected'; ?>>Active</option>
                <option value="inactive" <?php if ($batch['status']=='inactive') echo 'selected'; ?>>Inactive</option>
            </select>
        </div>
<br>
        <button type="submit" name="submit" class="btn btn-primary">
            Update Batch
        </button>

        <a href="list.php" class="btn btn-secondary">
            ← Back
        </a>
    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
