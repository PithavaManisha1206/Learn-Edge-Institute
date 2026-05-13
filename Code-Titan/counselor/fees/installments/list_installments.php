<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

// Fetch all installments with student names
$inst_q = mysqli_query($conn,
    "SELECT fi.id, u.name AS student_name, fi.amount, fi.due_date, fi.status
     FROM fee_installments fi
     JOIN student_profiles sp ON sp.id = fi.student_id
     JOIN users u ON u.id = sp.user_id
     ORDER BY fi.due_date ASC"
);

// Check for SQL errors
if(!$inst_q){
    die("Query Failed: " . mysqli_error($conn));
}

// Include header and sidebar
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
?>

<style>
.table-box {background:#fff;padding:20px;border-radius:6px;box-shadow:0 2px 8px rgba(0,0,0,0.15);margin-top:20px;}
.table-box table {width:100%;border-collapse:collapse;}
.table-box th, .table-box td {border:1px solid #ccc;padding:10px;text-align:left;}
.table-box th {background:#34495e;color:#fff;}
.action-btn {padding:5px 10px;border-radius:4px;text-decoration:none;color:#fff;margin-right:5px;}
.edit-btn {background:#2980b9;}
.delete-btn {background:#c0392b;}
.action-btn:hover {opacity:0.8;}
</style>

<div class="content-wrapper">
    <h2>Installments List</h2>
    <div class="table-box">
      <table>
            <tr>
                <th>#</th>
                <th>Student</th>
                <th>Amount</th>
                <th>Due Date</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
            <?php
            $count = 1;
            while($row = mysqli_fetch_assoc($inst_q)){
                echo "<tr>";
                echo "<td>".$count++."</td>";
                echo "<td>".$row['student_name']."</td>";
                echo "<td>₹".number_format($row['amount'],2)."</td>";
                echo "<td>".$row['due_date']."</td>";
                echo "<td>".ucfirst($row['status'])."</td>";
                echo "<td>
                        <a href='edit_installment.php?id=".$row['id']."' class='action-btn edit-btn'>Edit</a>
                        <a href='delete_installment.php?id=".$row['id']."' class='action-btn delete-btn' onclick='return confirm(\"Are you sure you want to delete this installment?\");'>Delete</a>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</div>

<?php
$conn->close();
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
?>
