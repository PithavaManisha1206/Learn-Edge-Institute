<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
$installment_id = $_GET['installment_id'] ?? 0;
$viewOnly       = isset($_GET['view']);

$payment = null;

/* ======================
   FETCH PAYMENT (VIEW)
====================== */
if($viewOnly){
    $payRes = mysqli_query($conn,
        "SELECT * FROM fee_payments WHERE installment_id='$installment_id'"
    );
    $payment = mysqli_fetch_assoc($payRes);
}

/* ======================
   COLLECT PAYMENT
====================== */
if(isset($_POST['collect_fee'])){
    $installment_id = intval($_POST['installment_id']);
    $paid_amount    = floatval($_POST['paid_amount']);
    $mode           = $_POST['mode'];
    $receipt_no     = $_POST['receipt_no'];

    mysqli_query($conn,
        "INSERT INTO fee_payments (installment_id, paid_amount, mode, receipt_no)
         VALUES ('$installment_id','$paid_amount','$mode','$receipt_no')"
    );

    mysqli_query($conn,
        "UPDATE fee_installments SET status='Paid' WHERE id='$installment_id'"
    );

    header("Location: fee_installments.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?= $viewOnly ? 'View Payment' : 'Collect Payment' ?></title>
<style>
body{font-family:Arial;background:#f4f6f9;}
.box{
    width:400px;
    margin:50px auto;
    background:#fff;
    padding:20px;
    border-radius:6px;
}
input,select{
    width:100%;
    padding:8px;
    margin:8px 0;
}
button{
    width:100%;
    padding:10px;
    background:green;
    color:#fff;
    border:none;
}
.readonly{
    background:#eee;
}
</style>
</head>

<body>

<div class="box">
<h3><?= $viewOnly ? 'Payment Details' : 'Collect Fees' ?></h3>

<?php if($viewOnly && $payment){ ?>

    <label>Paid Amount</label>
    <input class="readonly" value="₹<?= number_format($payment['paid_amount'],2) ?>" readonly>

    <label>Payment Mode</label>
    <input class="readonly" value="<?= $payment['mode'] ?>" readonly>

    <label>Receipt No</label>
    <input class="readonly" value="<?= $payment['receipt_no'] ?>" readonly>

<?php } elseif(!$viewOnly) { ?>

<form method="POST">
    <input type="hidden" name="installment_id" value="<?= $installment_id ?>">

    <label>Paid Amount</label>
    <input type="number" step="0.01" name="paid_amount" required>

    <label>Payment Mode</label>
    <select name="mode" required>
        <option>Cash</option>
        <option>UPI</option>
        <option>Online</option>
        <option>Card</option>
    </select>

    <label>Receipt No</label>
    <input type="text" name="receipt_no" required>

    <button type="submit" name="collect_fee">Collect Payment</button>
</form>

<?php } else { ?>

<p>No payment found.</p>

<?php } ?>

<br>
<a href="fee_installments.php">← Back</a>
</div>

</body>
</html>
