<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');
?>
<style>
/* Page background */
.main-content {
    background: #f4f6f9;
    padding: 25px;
    font-family: 'Segoe UI', sans-serif;
}

/* Header */
.page-header {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.page-header h2 {
    font-weight: 600;
    color: #333;
}

.page-header .btn-success {
    margin-left: auto;
}

/* Card */
.table-card {
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
}

/* Table */
.table-custom {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}

.table-custom thead {
    background: #343a40;
    color: #fff;
}

.table-custom th,
.table-custom td {
    padding: 10px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

.table-custom tbody tr:hover {
    background: #f1f1f1;
}

/* Status badges */
.badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.badge-active {
    background: #0a3d62;
    color: #fff;
}

.badge-inactive {
    background: #dc3545;
    color: #fff;
}

/* Buttons */
.btn {
    padding: 5px 10px;
    font-size: 13px;
    border-radius: 4px;
    text-decoration: none;
    color: #fff;
}

.btn-success {
    background:#0a3d62;
}
.btn-success:hover {
    background: #0a3d62;
}
.btn-edit {
    background: #0a3d62;
}

.btn-delete {
    background: #dc3545;
}

.btn:hover {
    opacity: 0.85;
}
</style>

<div class="main-content">
    <div class="d-flex align-items-center mb-3">
        <h2 class="mb-0">Subjects</h2>
        <br>
        <a href="add.php" class="btn btn-success ms-auto">
            + Add Subject
        </a>
    </div>
    <br>

<?php
$sql = "SELECT 
            s.id,
            s.subject_name,
            c.course_name,
            s.status
        FROM subjects s
        INNER JOIN courses c ON s.course_id = c.id
        ORDER BY s.id ";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>

<table border="1" width="100%" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Subject Name</th>
        <th>Course Name</th>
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
        <td><?php echo $row['subject_name']; ?></td>
        <td><?php echo $row['course_name']; ?></td>
        <td>
            <?php echo ($row['status'] == 'active') ? 'Active' : 'Inactive'; ?>
        </td>
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>"
               style="padding:5px 8px; background:#0a3d62; color:#fff; text-decoration:none;">
               Edit
            </a>
        </td>
        <td>
            <a href="delete.php?id=<?php echo $row['id']; ?>"
               onclick="return confirm('Are you sure you want to delete this subject?');"
               style="padding:5px 8px; background:red; color:#fff; text-decoration:none;">
               Delete
            </a>
        </td>
    </tr>
<?php
    }
} else {
    echo "<tr><td colspan='6'>No Records Found</td></tr>";
}
?>
</table>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
