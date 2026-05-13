<?php
include $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

/* Handle form submit BEFORE any output */
if (isset($_POST['submit'])) {

    $course_id    = intval($_POST['course_id']);
    $total_amount = floatval($_POST['total_amount']);

    $query = "INSERT INTO fee_structures (course_id, total_amount)
              VALUES ('$course_id', '$total_amount')";

    if (mysqli_query($conn, $query)) {
        header("Location: list_fee_structure.php");
        exit;
    } else {
        $error = "Something went wrong!";
    }
}

/* Fetch courses for dropdown */
$courses = mysqli_query($conn, "SELECT id, course_name FROM courses");

include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
?>

<style>
.form-box {
    background:#fff;
    padding:20px;
    border-radius:6px;
    box-shadow:0 2px 8px rgba(0,0,0,0.15);
    max-width:500px;
}
.form-box label {
    font-weight:bold;
    display:block;
    margin-top:15px;
}
.form-box input, .form-box select {
    width:100%;
    padding:8px;
    margin-top:5px;
}
.submit-btn {
    background:#27ae60;
    color:#fff;
    padding:10px;
    border:none;
    margin-top:20px;
    cursor:pointer;
    width:100%;
}
.submit-btn:hover {opacity:0.9;}
.error {color:red; margin-top:10px;}
</style>

<div class="content-wrapper">
    <h2>Add Fee Structure</h2>

    <div class="form-box">
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>

        <form method="post">
            <label>Course</label>
            <select name="course_id" required>
                <option value="">Select Course</option>
                <?php while($c = mysqli_fetch_assoc($courses)) { ?>
                    <option value="<?= $c['id'] ?>"><?= $c['course_name'] ?></option>
                <?php } ?>
            </select>

            <label>Total Amount</label>
            <input type="number" name="total_amount" step="0.01" required>

            <button type="submit" name="submit" class="submit-btn">Save Fee Structure</button>
        </form>
    </div>
</div>

<?php
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
$conn->close();
?>
