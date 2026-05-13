<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

if(!isset($_GET['id'])){
    header("Location: list_installments.php");
    exit;
}

$id = intval($_GET['id']);
$message = "";

// Fetch existing installment
$inst_q = mysqli_query($conn, "SELECT * FROM fee_installments WHERE id='$id'");
if(mysqli_num_rows($inst_q) == 0){
    header("Location: list_installments.php");
    exit;
}
$inst = mysqli_fetch_assoc($inst_q);

// Handle form submission
if(isset($_POST['update'])){
    $amount   = floatval($_POST['amount']);
    $due_date = $_POST['due_date'];
    $status   = $_POST['status'];

    mysqli_query($conn,
        "UPDATE fee_installments
         SET amount='$amount', due_date='$due_date', status='$status'
         WHERE id='$id'"
    );

    $message = "<div class='success-msg'>Installment updated successfully</div>";
}

// Include layout
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
?>

<style>
.form-box {background:#fff;padding:25px;width:450px;border-radius:6px;box-shadow:0 2px 8px rgba(0,0,0,0.15);margin-top:20px;}
.form-box h3 {margin-bottom:15px;font-size:18px;color:#333;}
.form-group {margin-bottom:15px;}
.form-group label {display:block;font-size:14px;margin-bottom:5px;color:#555;}
.form-group input, .form-group select {width:100%;padding:9px;border:1px solid #ccc;border-radius:4px;font-size:14px;}
.form-btn {background:#34495e;color:#fff;padding:10px 18px;border:none;border-radius:4px;cursor:pointer;}
.form-btn:hover {background:#2c3e50;}
.success-msg {background:#e8f8f5;color:#1e8449;padding:10px;margin-bottom:15px;border-radius:4px;}
</style>

<div class="content-wrapper">
    <h2>Edit Installment</h2>
    <div class="form-box">
        <h3>Installment Form</h3>
        <?php echo $message; ?>
        <form method="post">
            <div class="form-group">
                <label>Amount</label>
                <input type="number" name="amount" step="0.01" value="<?php echo $inst['amount']; ?>" required>
            </div>
            <div class="form-group">
                <label>Due Date</label>
                <input type="date" name="due_date" value="<?php echo $inst['due_date']; ?>" required>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" required>
                    <option value="pending" <?php if($inst['status']=='pending') echo "selected"; ?>>Pending</option>
                    <option value="paid" <?php if($inst['status']=='paid') echo "selected"; ?>>Paid</option>
                </select>
            </div>
            <button type="submit" name="update" class="form-btn">Update</button>
            <a href="list_installments.php" class="form-btn" style="background:#777;">Back</a>
        </form>
    </div>
</div>

<?php
$conn->close();
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
?>
