<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');
?>
<style>
/* Page container */
.main-content {
    background: #f4f6f9;
    padding: 20px;
    font-family: 'Segoe UI', sans-serif;
}

/* Page header */
.page-header {
    display: flex;
    align-items: center;
    margin-bottom: 20px;
}

.page-header h2 {
    font-weight: 600;
    color: #333;
}

.page-header a {
    margin-left: auto;
}

/* Card */
.table-card {
    background: #fff;
    border-radius: 8px;
    padding: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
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

/* Status badge */
.badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}

.badge-active {
    background: #28a745;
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
    background: #0a3d62;
    
}
.btn-success:hover {
    background: #0a3d62;
}

.btn-warning {
    background: #214056ff;
    color: #f1f3f5ff;
}
.btn-warning:hover {
    background: #0a3d62;
}

.btn-danger {
    background: #dc3545;
}
.btn-danger:hover {
    background: #dc3545;
}
.btn:hover {
    opacity: 0.85;
}

</style>

<div class="main-content">

   <div class="d-flex align-items-center mb-3">
    <h2 class="mb-0">Faculty Profiles</h2>
    <br>
    <a href="add.php" class="btn btn-success ms-auto">
        + Add Faculty
    </a>
</div>
<br>



    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Employee Code</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Gender</th>
                <th>Joining Date</th>
                <th>Qualification</th>
                <th>Experience (Years)</th>
                <th>Specialization</th>
                <th>Status</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sql = "
                SELECT
                    fp.id AS faculty_id,
                    fp.user_id,
                    fp.employee_code,
                    fp.joining_date,
                    fp.qualification,
                    fp.experience_years,
                    fp.specialization,
                    u.name,
                    u.email,
                    u.mobile,
                    u.gender,
                    u.status
                FROM faculty_profiles fp
                INNER JOIN users u ON fp.user_id = u.id
                ORDER BY fp.id 
            ";

            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo $row['faculty_id']; ?></td>
                    <td><?php echo $row['employee_code']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['mobile']; ?></td>
                    <td><?php echo $row['gender']; ?></td>
                    <td><?php echo $row['joining_date']; ?></td>
                    <td><?php echo $row['qualification']; ?></td>
                    <td><?php echo $row['experience_years']; ?></td>
                    <td><?php echo $row['specialization']; ?></td>
                    <td><?php echo ($row['status'] == 'active') ? 'Active' : 'Inactive'; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['faculty_id']; ?>" class="btn btn-warning">
                            Edit
                        </a>
                    </td>
                    <td>
                        <a href="delete.php?id=<?php echo $row['faculty_id']; ?>"
                           class="btn btn-danger"
                           onclick="return confirm('Are you sure you want to delete this record?');">
                            Delete
                        </a>
                    </td>
                </tr>
            <?php
                }
            } else {
                echo "<tr>
                        <td colspan='12' align='center'>No Records Found</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
