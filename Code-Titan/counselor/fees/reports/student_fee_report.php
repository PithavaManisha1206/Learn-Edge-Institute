<?php
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

$student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
?>

<div class="main-content">
    <h1>Student Fee Report</h1>

    <form method="POST" action="">
        <label for="student_id">Enter Student ID:</label>
        <input type="number" name="student_id" id="student_id" required>
        <button type="submit">Show Report</button>
    </form>

    <?php if($student_id > 0): ?>
        <h3>Report for Student ID: <?php echo $student_id; ?></h3>

        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>Installment ID</th>
                <th>Amount</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Paid Amount</th>
                <th>Payment Date</th>
                <th>Mode</th>
                <th>Receipt No</th>
            </tr>

            <?php
            $result = $conn->query("
                SELECT fi.id AS installment_id, fi.amount, fi.due_date, fi.status, 
                       fp.paid_amount, fp.payment_date, fp.mode, fp.receipt_no
                FROM fee_installments fi
                LEFT JOIN fee_payments fp ON fi.id = fp.installment_id
                WHERE fi.student_id='$student_id'
                ORDER BY fi.due_date ASC
            ");

            if(!$result){
                die("Query failed: " . $conn->error);
            }

            if($result->num_rows > 0){
                while($row = $result->fetch_assoc()){
                    echo "<tr>
                            <td>{$row['installment_id']}</td>
                            <td>{$row['amount']}</td>
                            <td>{$row['due_date']}</td>
                            <td>{$row['status']}</td>
                            <td>{$row['paid_amount']}</td>
                            <td>{$row['payment_date']}</td>
                            <td>{$row['mode']}</td>
                            <td>{$row['receipt_no']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='8'>No records found for this student.</td></tr>";
            }
            ?>
        </table>
    <?php endif; ?>
</div>

<?php
$conn->close();
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
?>
