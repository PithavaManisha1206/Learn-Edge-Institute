<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');
?>

<style>
/* ===== PAGE CARD ===== */
.table-card {
    background: #fff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
}

/* ===== HEADER ===== */
.page-title {
    font-size: 30px;
    font-weight: 600;
    border-left: 5px solid #0a3d62;
    padding-left: 10px;
}

/* ===== TABLE ===== */
.custom-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}

.custom-table thead {
    background: #0a3d62;
    color: #fff;
}

.custom-table th,
.custom-table td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #110d0dff;
}

.custom-table tbody tr:hover {
    background: #f4f6f8;
}

/* ===== STATUS BADGE ===== */
.status-active {
    background: #198754;
    color: #fff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 13px;
}

.status-inactive {
    background: #dc3545;
    color: #fff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 13px;
}

/* ===== BUTTONS ===== */
.btn-add {
    background: #0a3d62;
    color: #fff;
    padding: 8px 14px;
    border-radius: 6px;
    text-decoration: none;
}

.btn-add:hover {
    background: #334756ff;
    color: #fff;
}

.btn-edit {
    background: #0a3d62;
    color: #fff;
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
}

.btn-delete {
    background: #ce3444;
    color: #fff;
    padding: 6px 10px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
}

.btn-edit:hover,
.btn-delete:hover {
    opacity: 0.85;
}
</style>

<br>
<div class="main-content" style="padding:20px;">
    <div class="d-flex align-items-center mb-3">
        <h1 class="mb-0">Courses List</h1>
        <br>
        <a href="add.php" class="btn-add ms-auto">
            + Add Course
        </a>
    </div>
    <br>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Course Name</th>
                <th>Description</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
<?php
$sql = "SELECT id, course_name, description, status FROM courses ORDER BY id";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
            <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['course_name']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td>
                    <?php 
                        echo ($row['status'] == "active") 
                        ? '<span style="color:green;">Active</span>' 
                        : '<span style="color:red;">Inactive</span>'; 
                    ?>
                </td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>"
                       style="padding:5px 8px;background:#0a3d62;color:#fff;text-decoration:none;">
                       Edit
                    </a></td>
<td>
                    <a href="delete.php?id=<?php echo $row['id']; ?>"
                       onclick="return confirm('Are you sure you want to delete this course?');"
                       style="padding:5px 8px;background:red;color:#fff;text-decoration:none;">
                       Delete
                    </a>
                </td>
            </tr>
<?php
    } // end while
} else {
?>
            <tr>
                <td colspan="5">No records found</td>
            </tr>
<?php
}
?>
        </tbody>
    </table>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
