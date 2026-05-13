<?php
include('../../layouts/header.php');
include('../../layouts/sidebar_admin.php');
include('../../config/connect.php');

// Fetch users
$sql = "SELECT id, name, email, mobile, role, status, gender, created_at 
        FROM users 
        ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="main-content" style="padding:20px;">
    <h1 class="mb-4">User Report</h1>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Mobile</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Gender</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= htmlspecialchars($row['name']); ?></td>
                                <td><?= htmlspecialchars($row['email']); ?></td>
                                <td><?= $row['mobile']; ?></td>
                                <td>
                                    <span class="badge bg-info text-dark">
                                        <?= ucfirst($row['role']); ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 1) { ?>
                                        <span class="badge bg-success">Active</span>
                                    <?php } else { ?>
                                        <span class="badge bg-danger">Inactive</span>
                                    <?php } ?>
                                </td>
                                <td><?= ucfirst($row['gender']); ?></td>
                                <td><?= date('d M Y', strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="8" class="text-center">No users found</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../../layouts/footer.php'; ?>
