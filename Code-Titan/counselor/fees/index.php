<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');
require_once '../../config/connect.php';
?>

<style>
.form-box {
    background: #ffffff;
    padding: 25px;
    width: 450px;
    border-radius: 6px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    margin-top: 20px;
}

.form-box h3 {
    margin-bottom: 15px;
    font-size: 18px;
    color: #333;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-size: 14px;
    margin-bottom: 5px;
    color: #555;
}

.form-group input,
.form-group select {
    width: 100%;
    padding: 9px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #34495e;
    outline: none;
}

.form-btn {
    background: #34495e;
    color: #fff;
    padding: 10px 18px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
}

.form-btn:hover {
    background: #2c3e50;
}
</style>

<div class="content-wrapper">
    <h2>Fees Module</h2>

    <div class="form-box">
        <h3>Quick Fee Search</h3>

        <form method="get" action="reports/student_fee_report.php">

            <div class="form-group">
                <label>Student ID</label>
                <input type="number" name="student_id" required>
            </div>

            <div class="form-group">
                <label>Course</label>
                <select name="course_id" required>
                    <option value="">Select Course</option>
                    <?php
                    $course_q = mysqli_query($conn, "SELECT id, course_name FROM courses WHERE status=1");
                    while($course = mysqli_fetch_assoc($course_q)){
                        echo "<option value='{$course['id']}'>{$course['course_name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label>Payment Status</label>
                <select name="status">
                    <option value="">All</option>
                    <option value="Paid">Paid</option>
                    <option value="Pending">Pending</option>
                </select>
            </div>

            <button type="submit" class="form-btn">Search</button>
        </form>
    </div>
</div>

<?php
$conn->close();
include('../../layouts/footer.php');
?>
