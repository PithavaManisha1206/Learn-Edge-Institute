<?php
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';
?>

<div class="main-content">
    <h1>Fee Collection Report</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Payment ID</th>
            <th>Installment ID</th>
            <th>Student ID</th>
            <th>Paid Amount</th>
            <th>Payment Date</th>
            <th>Mode</th>
            <th>Receipt No</th>
        </tr>

        <?php
        $result = $conn->query("
            SELECT fp.id, fp.installment_id, fi.student_id, fp.paid_amount, fp.payment_date, fp.mode, fp.receipt_no
            FROM fee_payments fp
            LEFT JOIN fee_installments fi ON fp.installment_id = fi.id
            ORDER BY fp.payment_date DESC
        ");

        if(!$result){
            die("Query failed: " . $conn->error);
        }

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['installment_id']}</td>
                        <td>{$row['student_id']}</td>
                        <td>{$row['paid_amount']}</td>
                        <td>{$row['payment_date']}</td>
                        <td>{$row['mode']}</td>
                        <td>{$row['receipt_no']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No payments found.</td></tr>";
        }
        ?>
    </table>
</div>

<?php
$conn->close();
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
?>
