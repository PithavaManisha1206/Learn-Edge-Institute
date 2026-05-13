<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

/* INSERT DATA */
if (isset($_POST['submit'])) {

    $batch_name = $_POST['batch_name'];
    $course_id  = $_POST['course_id'];
    $start_time = $_POST['start_time'];
    $end_time   = $_POST['end_time'];
    $capacity   = $_POST['capacity'];
    // $status     = $_POST['status'];

    $status = ($_POST['status'] == 1) ? 'active' : 'inactive';

$sql = "INSERT INTO batches 
(batch_name, course_id, start_time, end_time, capacity, status)
VALUES 
('$batch_name', '$course_id', '$start_time', '$end_time', '$capacity', '$status')";



    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Batch added successfully');
                        window.location='list.php';
</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<style>
    
/* ===== FORM STYLING ===== */
.form-card {
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    max-width: 800px;
    
}

.form-title {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 20px;
    border-left: 5px solid #0a3d62 ;
    padding-left: 10px;
}

.form-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 12px;
}

.form-table td {
    padding: 6px;
    vertical-align: middle;
}

.form-table label {
    font-weight: 500;
}

.form-control {
    width: 100%;
    padding: 8px 10px;
    border-radius: 6px;
    border: 1px solid #ced4da;
}

.form-control:focus {
    border-color: #0a3d62 ;
    outline: none;
            background-color: #f7fafcff !important;

}

.btn-group {
    margin-top: 20px;

}
/* Primary Button */
.btn-primary {
    background-color: #0a3d62;
    border-color: #0a3d62;
}

.btn-primary:hover {
    background-color: #07406a;
    border-color: #07406a;
}

/* Secondary Button */
.btn-secondary {
    background-color: #6c757d;
    border-color: #6c757d;
}

.btn-secondary:hover {
    background-color: #5a6268;
    border-color: #5a6268;
}

</style>
<div class="main-content" style="padding:20px;" >
    <h1>Add Batch</h1>

    <form method="post" style="padding:20px;">

        <div class="form-group">
            <label>Batch Name</label>
            <input type="text" name="batch_name" class="form-control" required>
        </div>
<br>
        <div class="form-group">
            <label>Course</label>
            <select name="course_id" class="form-control" required>
                <option value="">-- Select Course --</option>
                <?php
                $course_sql = "SELECT id, course_name FROM courses WHERE status=1";
                $course_res = mysqli_query($conn, $course_sql);
                while ($row = mysqli_fetch_assoc($course_res)) {
                ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo $row['course_name']; ?>
                    </option>
                <?php } ?>
            </select>
        </div>
<br>
        <div class="form-group">
            <label>Start Time</label>
            <input type="time" name="start_time" class="form-control" required>
        </div>
<br>
        <div class="form-group">
            <label>End Time</label>
            <input type="time" name="end_time" class="form-control" required>
        </div>
<br>
        <div class="form-group">
            <label>Capacity</label>
            <input type="number" name="capacity" class="form-control" required>
        </div>
<br>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
    <option value="1" selected>Active</option>
    <option value="0">Inactive</option>
</select>

        </div>
<br>
        <button type="submit" name="submit" class="btn btn-primary">
            Add Batch
        </button>
               
                
        <a href="list.php" class="btn btn-secondary me-2">
            ← Back
        </a>
                   
    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
