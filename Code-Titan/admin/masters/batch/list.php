<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');
?>
<style>
/* Page Title */
.main-content h2 {
    font-weight: 600;
    color: #0a3d62;
}

/* Add Button */
.btn-success {
    padding: 8px 14px;
    font-size: 15px;
    border-radius: 6px;
    background-color: #0a3d62 !important;

}

/* Table Styling */
table {
    border-collapse: collapse;
    background: #ffffff;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    border-radius: 8px;
    overflow: hidden;
}

/* Table Header */
table th {
    background-color: #0a3d62;
    color: #ffffff;
    font-weight: 600;
    text-align: center;
    padding: 12px;
}

/* Table Body */
table td {
    text-align: center;
    padding: 10px;
    font-size: 14px;
    color: #333;
}

/* Row Hover Effect */
table tr:hover {
    background-color: #f1f6fb;
}

/* Status Text */
.status-active {
    color: #28a745;
    font-weight: 600;
}

.status-inactive {
    color: #dc3545;
    font-weight: 600;
}


/* Action Buttons */
table a {
    border-radius: 4px;
    font-size: 13px;
    transition: 0.3s;
}

table a:hover {
    opacity: 0.85;
}

/* Edit Button */
table a[href*="edit"] {
    background-color: #0a3d62 !important;
}

/* Delete Button */
table a[href*="delete"] {
    background-color: #d5321fff !important;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    table {
        font-size: 13px;
    }

    table th,
    table td {
        padding: 8px;
    }
}
</style>

<div class="main-content">
<div class="d-flex align-items-center mb-3">
   <center> <h1 class="mb-0">Batches</h1></center>
    <br>
    <a href="add.php" class="btn btn-success ms-auto">
        + Add Batch
    </a>
</div>
<br>
<?php
// $sql = "SELECT `id`, `batch_name`, `course_name`, `capacity`, `status`, `start_time`, `end_time`
//         FROM `batches`
//         ORDER BY `id` DESC";

$sql = "SELECT 
            b.id,
            b.batch_name,
            c.course_name,
            b.start_time,
            b.end_time,
            b.capacity,
            b.status
        FROM batches b
        INNER JOIN courses c ON b.course_id = c.id
        ORDER BY b.id ";


$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<table border="1" width="100%" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Batch Name</th>
        <th>Course Id</th>
        <th>Start Time</th>
        <th>End Time</th>
        <th> Capacity</th>
        <th>Status</th>
        <th>Edit</th>
         <th>Delete</th>



    </tr>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
   <tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['batch_name']; ?></td>
    <td><?php echo $row['course_name']; ?></td>
    <td><?php echo $row['start_time']; ?></td>
    <td><?php echo $row['end_time']; ?></td>
    <td><?php echo $row['capacity']; ?></td>
    <td>
    <?php echo ($row['status'] == 'active') ? 'Active' : 'Inactive'; ?>
    </td>

    <td>
        <a href="edit.php?id=<?php echo $row['id']; ?>"
           style="padding:5px 8px;background:#0a3d62;color:#fff;text-decoration:none;">
           Edit
        </a></td>
<td>
        <a href="delete.php?id=<?php echo $row['id']; ?>"
           onclick="return confirm('Are you sure you want to delete this batch?');"
           style="padding:5px 8px;background:red;color:#fff;text-decoration:none;">
           Delete
        </a>
    </td>
</tr>

<?php
    }
} else {
    echo "<tr><td colspan='7'>No Records Found</td></tr>";
}

?>

</table>
</div>


<?php require_once '../../../layouts/footer.php'; ?>
