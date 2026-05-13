<?php
/* ==================================================
   DATABASE CONNECTION
   ================================================== */
require_once $_SERVER['DOCUMENT_ROOT'].'/Code-Titan/config/connect.php';

/* ==================================================
   DELETE LOGIC – MUST BE AT TOP (NO OUTPUT BEFORE)
   ================================================== */
if (isset($_GET['delete_id']) && is_numeric($_GET['delete_id'])) {

    $delete_id = (int) $_GET['delete_id'];

    $delete_sql = "DELETE FROM fee_structures WHERE id = $delete_id";
    mysqli_query($conn, $delete_sql);

    if (mysqli_affected_rows($conn) > 0) {
        header("Location: list_fee_structure.php");
        exit;
    } else {
        die("Delete failed: record not found.");
    }
}

/* ==================================================
   FETCH DATA
   ================================================== */
$fees = mysqli_query(
    $conn,
    "SELECT fs.id, c.course_name, fs.total_amount
     FROM fee_structures fs
     JOIN courses c ON c.id = fs.course_id"
);

/* ==================================================
   INCLUDE LAYOUTS
   ================================================== */
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/header.php');
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/sidebar_counselor.php');
?>

<style>
.table-box{
    background:#fff;
    padding:20px;
    border-radius:6px;
    box-shadow:0 2px 8px rgba(0,0,0,0.15);
    margin-top:20px;
}
.table-box table{
    width:100%;
    border-collapse:collapse;
}
.table-box th, .table-box td{
    border:1px solid #ccc;
    padding:10px;
}
.table-box th{
    background:#34495e;
    color:#fff;
}
.action-btn{
    padding:6px 10px;
    border-radius:4px;
    text-decoration:none;
    color:#fff;
    font-size:14px;
}
.edit-btn{ background:#2980b9; }
.delete-btn{ background:#c0392b; }
.action-btn:hover{ opacity:0.85; }
</style>

<div class="content-wrapper">
    <h2>Fee Structures</h2>

    <div class="table-box">
        <a href="add_fee_structure.php"
           class="action-btn edit-btn"
           style="margin-bottom:10px; display:inline-block;">
           Add Fee Structure
        </a>

        <table>
            <tr>
                <th>#</th>
                <th>Course</th>
                <th>Total Amount</th>
                <th>Actions</th>
            </tr>

            <?php $i=1; while($row = mysqli_fetch_assoc($fees)) { ?>
            <tr>
                <td><?= $i++; ?></td>
                <td><?= htmlspecialchars($row['course_name']); ?></td>
                <td>₹<?= number_format($row['total_amount'],2); ?></td>
                <td>
                    <a href="edit_fee_structure.php?id=<?= $row['id']; ?>"
                       class="action-btn edit-btn">Edit</a>

                    <a href="/Code-Titan/counselor/fees/fee_structure/list_fee_structure.php?delete_id=<?= $row['id']; ?>"
                       class="action-btn delete-btn"
                       onclick="return confirm('Are you sure you want to delete this fee structure?');">
                       Delete
                    </a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</div>

<?php
include($_SERVER['DOCUMENT_ROOT'].'/Code-Titan/layouts/footer.php');
$conn->close();
?>
