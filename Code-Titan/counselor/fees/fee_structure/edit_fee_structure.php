<?php
// 1️⃣ Connect and handle redirects BEFORE any output
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

if(!isset($_GET['id'])){
    header("Location: list_fee_structure.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch the existing fee structure
$fee_q = mysqli_query($conn,
    "SELECT fs.*, c.course_name
     FROM fee_structures fs
     JOIN courses c ON c.id = fs.course_id
     WHERE fs.id='$id'"
);

if(mysqli_num_rows($fee_q) == 0){
    header("Location: list_fee_structure.php");
    exit;
}

$fee = mysqli_fetch_assoc($fee_q);
$message = "";

// Handle form submission
if(isset($_POST['update'])){
    $total_amount = floatval($_POST['total_amount']);

    mysqli_query($conn,
        "UPDATE fee_structures
         SET total_amount='$total_amount'
         WHERE id='$id'"
    );

    $message = "<div class='success-msg'>Fee structure updated successfully</div>";
}

// 2️⃣ Now include header & sidebar AFTER all redirects
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
?>

<style>
.form-box { background:#fff; padding:25px; width:450px; border-radius:6px; box-shadow:0 2px 8px rgba(0,0,0,0.15); margin-top:20px;}
.form-box h3 {margin-bottom:15px;font-size:18px;color:#333;}
.form-group {margin-bottom:15px;}
.form-group label {display:block;font-size:14px;margin-bottom:5px;color:#555;}
.form-group input, .form-group select {width:100%;padding:9px;border:1px solid #ccc;border-radius:4px;font-size:14px;}
.form-btn {background:#34495e;color:#fff;padding:10px 18px;border:none;border-radius:4px;cursor:pointer;text-decoration:none;}
.form-btn:hover {background:#2c3e50;}
.success-msg {background:#e8f8f5;color:#1e8449;padding:10px;margin-bottom:15px;border-radius:4px;}
</style>

<div class="content-wrapper">
    <h2>Edit Fee Structure</h2>
    <div class="form-box">
        <h3>Fee Structure Form</h3>
        <?php echo $message; ?>
        <form method="post">
            <div class="form-group">
                <label>Course</label>
                <input type="text" value="<?php echo $fee['course_name']; ?>">
            </div>
            <div class="form-group">
                <label>Total Fee Amount</label>
                <input type="number" name="total_amount" step="0.01" value="<?php echo $fee['total_amount']; ?>" required>
            </div>
            <button type="submit" name="update" class="form-btn">Update Fee Structure</button>
            <a href="list_fee_structure.php" class="form-btn" style="background:#777;">Back</a>
        </form>
    </div>
</div>

<?php
$conn->close();
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
?>
