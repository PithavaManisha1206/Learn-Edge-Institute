<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

/* INSERT DATA */
if (isset($_POST['submit'])) {

    $course_name = $_POST['course_name'];
    $description = $_POST['description'];
    $status      = $_POST['status'];

    $sql = "INSERT INTO courses 
            (course_name, description, status) 
            VALUES 
            ('$course_name', '$description', '$status')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Course added successfully');
         window.location='list.php';
        </script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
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
    color: #555;
}

/* Inputs */
.form-control {
    width: 100%;
    padding: 10px 12px;
    border-radius: 6px;
    border: 1px solid #090808ff;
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
    
}

.btn-primary {
    background: #0a326eff;
    color: #fff;
}

.btn-primary:hover {
    background: #084298;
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
    <h1>Add Course</h1>
<br>
    <form method="post">
        <div class="form-group">
            <label>Course Name</label>
            <input type="text" name="course_name" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
<br>
        <button type="submit" name="submit" class="btn btn-primary">
            Add Course
        </button>
        <a href="list.php" class="btn btn-secondary me-2">
    ← Back
</a>
    </form>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
