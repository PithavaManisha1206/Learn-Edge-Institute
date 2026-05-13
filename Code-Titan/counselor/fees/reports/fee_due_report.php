<?php
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';
?>

<div class="main-content">
    <h1>Fee Due Report</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>Installment ID</th>
            <th>Student ID</th>
            <th>Amount</th>
            <th>Due Date</th>
            <th>Status</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM fee_installments WHERE status='pending' ORDER BY due_date ASC");

        if(!$result){
            die("Query failed: " . $conn->error);
        }

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td>{$row['student_id']}</td>
                        <td>{$row['amount']}</td>
                        <td>{$row['due_date']}</td>
                        <td>{$row['status']}</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No pending installments.</td></tr>";
        }
        ?>
    </table>
</div>

<?php
$conn->close();
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
?>
