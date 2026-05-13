<?php
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

/* ================= FETCH PAYMENT ================= */

if(isset($_GET['id'])){
    $payment_id = intval($_GET['id']);
    $query = "
        SELECT 
            fp.id,
            fp.receipt_no,
            fp.paid_amount,
            fp.mode,
            fp.payment_date,
            fi.amount AS installment_amount,
            fi.due_date,
            i.student_name,
            c.course_name
        FROM fee_payments fp
        LEFT JOIN fee_installments fi ON fp.installment_id = fi.id
        LEFT JOIN inquiries i ON fi.student_id = i.id
        LEFT JOIN courses c ON i.course_id = c.id
        WHERE fp.id = '$payment_id'
        LIMIT 1
    ";
} else {
    $query = "
        SELECT 
            fp.id,
            fp.receipt_no,
            fp.paid_amount,
            fp.mode,
            fp.payment_date,
            fi.amount AS installment_amount,
            fi.due_date,
            i.student_name,
            c.course_name
        FROM fee_payments fp
        LEFT JOIN fee_installments fi ON fp.installment_id = fi.id
        LEFT JOIN inquiries i ON fi.student_id = i.id
        LEFT JOIN courses c ON i.course_id = c.id
        ORDER BY fp.id DESC
        LIMIT 1
    ";
}

$result = mysqli_query($conn, $query);

if(!$result || mysqli_num_rows($result) == 0){
    echo "<div class='error'>No payment found.</div>";
    include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
    exit;
}

$payment = mysqli_fetch_assoc($result);
?>

<div class="content-wrapper">
    <h2>Payment Receipt</h2>

    <div class="receipt-box">
        <p><strong>Receipt No:</strong> <?= $payment['receipt_no']; ?></p>
        <p><strong>Payment ID:</strong> <?= $payment['id']; ?></p>

        <hr>

        <p><strong>Student Name:</strong> <?= $payment['student_name']; ?></p>
        <p><strong>Course Name:</strong> <?= $payment['course_name']; ?></p>

        <hr>

        <p><strong>Installment Amount:</strong> ₹ <?= $payment['installment_amount']; ?></p>
        <p><strong>Paid Amount:</strong> ₹ <?= $payment['paid_amount']; ?></p>
        <p><strong>Payment Mode:</strong> <?= ucfirst($payment['mode']); ?></p>

        <hr>

        <p><strong>Payment Date:</strong> <?= $payment['payment_date']; ?></p>
        <p><strong>Due Date:</strong> <?= $payment['due_date']; ?></p>
    </div>

    <button class="print-btn" onclick="window.print()">Print Receipt</button>
</div>

<style>
.receipt-box{
    background:#fff;
    padding:25px;
    max-width:520px;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}
.receipt-box p{
    margin:6px 0;
}
.receipt-box hr{
    margin:12px 0;
    border-top:1px dashed #ccc;
}
.print-btn{
    margin-top:15px;
    padding:10px 18px;
    background:#007bff;
    border:none;
    color:#fff;
    border-radius:6px;
    cursor:pointer;
}
@media print{
    header, aside, .print-btn{
        display:none;
    }
}
</style>

<?php
$conn->close();
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
?>
