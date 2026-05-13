<?php
session_start();
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_counselor.php');

// Ensure counselor is logged in
if (!isset($_SESSION['counselor_id'])) {
    header("Location: ../../counselor_login.php");
    exit;
}

$counselor_user_id = $_SESSION['counselor_id'];
?>

<style>
body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f8; }
.main-content { padding: 30px 20px; }
.page-title { text-align: center; font-size: 28px; color: #161d5eff; margin-bottom: 25px; }
.card { background: #fff; padding: 20px 25px; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.08); overflow-x: auto; }
.table { width: 100%; border-collapse: collapse; }
.table thead { background: #4a5cff; color: #140d0dff; }
.table th, .table td { padding: 12px 15px; text-align: center; border-bottom: 1px solid #ddd; font-size: 14px; }
.table tbody tr:nth-child(even) { background: #f9f9f9; }
.table tbody tr:hover { background: #f1f1ff; transition: 0.3s; }
.btn { padding: 6px 12px; border-radius: 8px; border: none; cursor: pointer; font-size: 13px; font-weight: 500; text-decoration: none; display: inline-block; transition: 0.3s; }
.btn-primary { background: linear-gradient(135deg, #4a5cff, #6c63ff); color: white; }
.btn-primary:hover { background: linear-gradient(135deg, #6c63ff, #4a5cff); transform: translateY(-2px); }
td a.btn { text-decoration: none; }
@media screen and (max-width: 768px) { .table th, .table td { padding: 10px 8px; font-size: 13px; } }
</style>

<div class="main-content">
    <h1 class="page-title">My Profile</h1>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Employee Code</th>
                    <th>Joining Date</th>
                    <th>Experience (Years)</th>
                    <th>Qualification</th>
                    <th>Remarks</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php
                // Join counselor_profiles with users to get name
                $query = "
                    SELECT cp.*, u.name AS counselor_name
                    FROM counselor_profiles cp
                    JOIN users u ON cp.user_id = u.id
                    WHERE cp.user_id = $counselor_user_id
                    LIMIT 1
                ";

                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0) {
                    $row = mysqli_fetch_assoc($result);
                ?>
                <tr>
                    <td><?= $row['id']; ?></td>
                    <td><?= htmlspecialchars($row['counselor_name']); ?></td>
                    <td><?= htmlspecialchars($row['employee_code']); ?></td>
                    <td><?= date('d-m-Y', strtotime($row['joining_date'])); ?></td>
                    <td><?= $row['experience_years']; ?></td>
                    <td><?= htmlspecialchars($row['qualification']); ?></td>
                    <td><?= htmlspecialchars($row['remarks']); ?></td>
                    <td>
                        <a href="update.php?id=<?= $row['id']; ?>" 
                           class="btn btn-primary btn-sm">
                            Update
                        </a>
                    </td>
                </tr>
                <?php
                } else {
                    echo "<tr><td colspan='8'>No Profile Found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('../../layouts/footer.php'); ?>
