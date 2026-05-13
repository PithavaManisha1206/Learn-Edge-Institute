<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
$sql = "SELECT id, student_id, amount, due_date, status
        FROM fee_installments
        ORDER BY due_date ASC";

$result = mysqli_query($conn, $sql);

if(!$result){
    die("Query Failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Fee Installments</title>
<style>
body{font-family:Arial;background:#f4f6f9;}
h2{text-align:center;}
table{
    width:95%;
    margin:20px auto;
    border-collapse:collapse;
    background:#fff;
}
th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}
th{background:#f2f2f2;}
.pending{color:red;font-weight:bold;}
.paid{color:green;font-weight:bold;}
.btn{
    padding:6px 12px;
    color:#fff;
    text-decoration:none;
    border-radius:4px;
    font-size:14px;
}
.btn-collect{background:#007bff;}
.btn-view{background:green;}
</style>
</head>

<body>

<h2>Fee Installments</h2>

<table>
<tr>
    <th>ID</th>
    <th>Student ID</th>
    <th>Amount</th>
    <th>Due Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if(mysqli_num_rows($result) > 0){ ?>
<?php while($row = mysqli_fetch_assoc($result)){ ?>
<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['student_id']; ?></td>
    <td>₹<?= number_format($row['amount'],2); ?></td>
    <td><?= $row['due_date']; ?></td>
    <td class="<?= strtolower($row['status']); ?>">
        <?= $row['status']; ?>
    </td>
    <td>
        <?php if($row['status'] === 'pending'){ ?>
            <!-- COLLECT FEES -->
            <a class="btn btn-collect"
               href="collect_payment.php?installment_id=<?= $row['id']; ?>">
               Collect Fees
            </a>
        <?php } else { ?>
            <!-- VIEW PAYMENT -->
            <a class="btn btn-view"
               href="payment_receipt.php?installment_id<?= $row['id']; ?>&view=1">
               View Payment
            </a>
        <?php } ?>
    </td>
</tr>
<?php } ?>
<?php } else { ?>
<tr>
    <td colspan="6">No Installments Found</td>
</tr>
<?php } ?>

</table>

</body>
</html>
