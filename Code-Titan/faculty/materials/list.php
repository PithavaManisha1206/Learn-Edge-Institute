<?php
session_start();
include('../../config/connect.php');
include('../../layouts/header.php');
include('../../layouts/sidebar_faculty.php');

if (!isset($_SESSION['faculty_id'])) {
    header("Location: ../../faculty_login.php");
    exit();
}

$faculty_id = $_SESSION['faculty_id'];

// Handle deletion
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);

    $q = "SELECT file_path FROM study_materials WHERE id = '$id' AND faculty_id = '$faculty_id'";
    $res = mysqli_query($conn, $q);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);

        // Delete physical file if exists
        if (file_exists('../../' . $row['file_path'])) {
            unlink('../../' . $row['file_path']);
        }

        mysqli_query($conn, "DELETE FROM study_materials WHERE id = '$id' AND faculty_id = '$faculty_id'");
    }

    header("Location: list.php");
    exit();
}

// Fetch study materials with faculty name and batch name
$query = "
    SELECT 
        sm.id,
        sm.title,
        sm.file_path,
        sm.uploaded_at,
        u.name AS faculty_name,
        b.batch_name
    FROM study_materials sm
    LEFT JOIN users u ON sm.faculty_id = u.id
    LEFT JOIN batches b ON sm.batch_id = b.id
    WHERE sm.faculty_id = '$faculty_id'
    ORDER BY sm.uploaded_at DESC
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die("Database query error: " . mysqli_error($conn));
}

?>

<style>
/* Your CSS styles unchanged */
</style>

<div class="container">
    <h3>Materials List</h3>
    <a href="upload.php" class="add-material">Add Materials</a>

    <table>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Faculty</th>
            <th>Batch</th>
            <th>Upload Date</th>
            <th>File</th>
            <th>Action</th>
        </tr>

        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php $i = 1; ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= $i ?></td>
                    <td><?= htmlspecialchars($row['title']) ?></td>
                    <td><?= htmlspecialchars($row['faculty_name'] ?? 'N/A') ?></td>
                    <td><?= htmlspecialchars($row['batch_name'] ?? 'N/A') ?></td>
                    <td><?= date('d M Y', strtotime($row['uploaded_at'])) ?></td>
                    <td>
    <a href="../../uploads/notes/<?= htmlspecialchars(basename($row['file_path'])) ?>" target="_blank">View</a>
</td>

                    <td>
                        <a href="list.php?delete_id=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this material?')">Delete</a>
                    </td>
                </tr>
                <?php $i++; ?>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7">No materials uploaded yet.</td></tr>
        <?php endif; ?>
    </table>
</div>

<?php include('../../layouts/footer.php'); ?>
