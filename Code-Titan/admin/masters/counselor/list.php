<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');
?>
<style>
    /* Page Container */
.main-content {
    background: #f5f7fb;
    padding: 25px;
    border-radius: 12px;
}

/* Page Heading */
.main-content h1 {
    font-weight: 600;
    color: #090909ff;
}

/* Add Button */
.btn-success {
    background-color: #0a3d62 !important;
    border: none;
    padding: 10px 16px;
    font-size: 14px;
    border-radius: 6px;
}

/* Card Style */
.table-card {
    background: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
}

/* Table */
.table {
    margin-bottom: 0;
    font-size: 14px;
}

/* Table Header */
.table thead th {
    background-color: #0a3d62;
    color: #ffffff;
    text-align: center;
    vertical-align: middle;
    position: sticky;
    top: 0;
    z-index: 2;
}

/* Table Body */
.table tbody td {
    vertical-align: middle;
    text-align: center;
}

/* Hover Effect */
.table tbody tr:hover {
    background-color: #f0f6ff;
    transition: 0.3s;
}

/* Status Badge */
.status-active {
    background-color: #28a745;
    color: #fff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
}

.status-inactive {
    background-color: #dc3545;
    color: #fff;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 12px;
}

/* Common button size */
.btn-action {
    padding: 5px 10px;
    font-size: 13px;
    border-radius: 6px;
    border: none;
}

/* Edit Button */
.btn-edit {
    background-color: #0a3d62 !important;
    color: #ffffff;
}

/* Delete Button */
.btn-delete {
    background-color: #dc3545 !important;
    color: #ffffff;
}

/* Hover Effects */
.btn-edit:hover {
    background-color: #083252 !important;
}

.btn-delete:hover {
    background-color: #b52a37 !important;
}

/* Empty State */
.no-records {
    font-size: 15px;
    color: #6c757d;
}

/* Responsive */
@media (max-width: 768px) {
    .table {
        font-size: 12px;
    }

    .btn-sm {
        margin-bottom: 5px;
    }
}

    </style>
<div class="main-content">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Counselor Profiles</h1>
        <br>
        <br>
        <a href="add.php" class="btn btn-success">
            + Add Counselor
        </a>
    </div>
<br>
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Employee Code</th>
                <th>Name</th>
                <th>Email</th>
                <th>Mobile</th>
                <th>Gender</th>
                <th>Joining Date</th>
                <th>Experience (Years)</th>
                <th>Qualification</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT 
                    cp.id AS counselor_id,
                    cp.user_id,
                    cp.employee_code,
                    cp.joining_date,
                    cp.experience_years,
                    cp.qualification,
                    cp.remarks,
                    u.name,
                    u.email,
                    u.mobile,
                    u.gender,
                    u.status
                FROM counselor_profiles cp
                INNER JOIN users u ON cp.user_id = u.id
                ORDER BY cp.id ";

            $result = mysqli_query($conn, $query);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
            ?>
                <tr>
                    <td><?php echo $row['counselor_id']; ?></td>
                    <td><?php echo $row['employee_code']; ?></td>
                    <td><?php echo $row['name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['mobile']; ?></td>
                    <td><?php echo $row['gender']; ?></td>
                    <td><?php echo $row['joining_date']; ?></td>
                    <td><?php echo $row['experience_years']; ?></td>
                    <td><?php echo $row['qualification']; ?></td>
                    <td><?php echo ($row['status'] == 'active') ? 'Active' : 'Inactive'; ?></td>
                    <td><?php echo $row['remarks']; ?></td>
                    <td>
                        <a href="edit.php?id=<?php echo $row['counselor_id']; ?>" 
                           class="btn btn-sm btn-action btn-edit">Edit</a>
                    </td>
                    <td>
                        <a href="delete.php?id=<?php echo $row['counselor_id']; ?>" 
                           class="btn btn-sm btn-action btn-delete"
                           onclick="return confirm('Are you sure you want to delete this counselor profile?');">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php
                }
            } else {
                echo "<tr>
                        <td colspan='13' class='text-center'>No records found</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
