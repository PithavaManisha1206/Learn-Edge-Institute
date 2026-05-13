<?php
include('../../../layouts/header.php');
include('../../../layouts/sidebar_admin.php');
include('../../../config/connect.php');

/* UPDATE CAPACITY */
if (isset($_POST['update_capacity'])) {

    $id       = $_POST['id'];
    $capacity = $_POST['capacity'];

    $sql = "UPDATE batches SET capacity='$capacity' WHERE id='$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Capacity updated successfully'); window.location.href='manage_batch_capacity.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

/* FETCH BATCH FOR CAPACITY EDIT */
$edit_row = null;
if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $result = mysqli_query($conn, "SELECT * FROM batches WHERE id='$edit_id'");
    $edit_row = mysqli_fetch_assoc($result);
}

/* FETCH ALL BATCHES */
$batches = mysqli_query($conn, "SELECT * FROM batches ORDER BY id DESC");
?>

<div class="main-content">
    <h2>Manage Batch Capacity</h2>

    <!-- CAPACITY EDIT FORM -->
    <?php if ($edit_row) { ?>
        <h4>Edit Capacity for: <?php echo $edit_row['batch_name']; ?></h4>

        <form method="post">
            <input type="hidden" name="id" value="<?php echo $edit_row['id']; ?>">

            <div class="form-group">
                <label>Capacity</label>
                <input type="number" name="capacity" class="form-control"
                       value="<?php echo $edit_row['capacity']; ?>" required>
            </div>

            <button type="submit" name="update_capacity" class="btn btn-success">
                edit Capacity
            </button>
            <a href="manage_batch_capacity.php" class="btn btn-secondary">Cancel</a>
        </form>
        <hr>
    <?php } ?>

    <!-- BATCH LIST -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Batch Name</th>
                <th>Course ID</th>
                <th>Start</th>
                <th>End</th>
                <th>Capacity</th>
                <th>Status</th>
                <th width="120">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($batches)) { ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['batch_name']; ?></td>
                    <td><?php echo $row['course_id']; ?></td>
                    <td><?php echo $row['start_time']; ?></td>
                    <td><?php echo $row['end_time']; ?></td>
                    <td><?php echo $row['capacity']; ?></td>
                    <td><?php echo ($row['status']==1) ? 'Active' : 'Inactive'; ?></td>
                    <td>
                        <a href="manage_batch_capacity.php?edit_id=<?php echo $row['id']; ?>"
                           class="btn btn-primary btn-sm">
                           Edit Capacity
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<?php require_once '../../../layouts/footer.php'; ?>
